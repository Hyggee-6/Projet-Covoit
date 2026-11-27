<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Mailer\Mailer;

class TrajetsController extends AppController
{
    public function creer()
    {
        $session = $this->request->getSession();
        if (!$session->read('Auth.user_id')) {
            return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
        }
        $this->viewBuilder()->setLayout('accueil');

        $trips = $this->fetchTable('Trips');
        $trip = $trips->newEmptyEntity();

        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['driver_id'] = $session->read('Auth.user_id');

            if (!empty($data['departure_time']) && strtotime($data['departure_time']) < time()) {
                $this->Flash->error('La date de départ ne peut pas être dans le passé.');
            } else {
                $trip = $trips->newEntity($data, [
                    'fields' => ['departure_city', 'arrival_city', 'departure_time', 'arrival_time', 'seats', 'driver_id'],
                    'associated' => [],
                ]);

                if (!$trip->getErrors() && $trips->save($trip)) {
                    $this->Flash->success('Trajet ajouté !');
                    return $this->redirect(['controller' => 'Accueil', 'action' => 'gotomain']);
                }
                $this->Flash->error('Le trajet n\'a pas pu être enregistré, vérifie les champs.');
            }
        }

        $this->set(compact('trip'));
    }

    public function mesTrajets()
    {
        $uid = $this->request->getSession()->read('Auth.user_id');
        if (!$uid) {
            return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
        }
        $this->viewBuilder()->setLayout('accueil');

        $mesTrajets = $this->fetchTable('Trips')->find()
            ->contain(['Bookings'])
            ->where(['Trips.driver_id' => $uid])
            ->orderBy(['Trips.departure_time' => 'DESC'])
            ->all();

        $mesReservations = $this->fetchTable('Bookings')->find()
            ->contain(['Trips' => ['Drivers']])
            ->where(['Bookings.passenger_id' => $uid])
            ->orderBy(['Trips.departure_time' => 'DESC'])
            ->all();

        $this->set(compact('mesTrajets', 'mesReservations'));
    }

    public function modifier($id)
    {
        $uid = $this->request->getSession()->read('Auth.user_id');
        if (!$uid) {
            return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
        }
        $this->viewBuilder()->setLayout('accueil');

        $trips = $this->fetchTable('Trips');
        $trip = $trips->find()
            ->where(['Trips.id' => $id, 'Trips.driver_id' => $uid])
            ->contain(['Bookings'])
            ->first();

        if (!$trip) {
            $this->Flash->error('Trajet introuvable.');
            return $this->redirect(['action' => 'mesTrajets']);
        }

        if ($this->request->is(['post', 'put'])) {
            $trip = $trips->patchEntity($trip, $this->request->getData(), [
                'fields' => ['departure_city', 'arrival_city', 'departure_time', 'arrival_time', 'seats'],
            ]);

            if (!$trip->getErrors() && $trips->save($trip)) {
                $this->Flash->success('Trajet modifié !');
                return $this->redirect(['action' => 'mesTrajets']);
            }
            $this->Flash->error('Modification impossible, vérifie les champs.');
        }

        $this->set(compact('trip'));
    }

    public function supprimer($id)
    {
        $this->request->allowMethod(['post']);
        $uid = $this->request->getSession()->read('Auth.user_id');

        $trips = $this->fetchTable('Trips');
        $trip = $trips->find()
            ->where(['Trips.id' => $id, 'Trips.driver_id' => $uid])
            ->contain(['Bookings.Passengers'])
            ->first();

        if (!$trip) {
            $this->Flash->error('Trajet introuvable.');
            return $this->redirect(['action' => 'mesTrajets']);
        }

        $nomTrajet = $trip->departure_city . ' → ' . $trip->arrival_city;
        $bookings = $trip->bookings;

        $bookingsTable = $this->fetchTable('Bookings');
        foreach ($bookings as $booking) {
            $bookingsTable->delete($booking);
        }

        if ($trips->delete($trip)) {
            foreach ($bookings as $booking) {
                if (!empty($booking->passenger->email)) {
                    $this->envoyerMail(
                        $booking->passenger->email,
                        'Annulation de trajet par le conducteur',
                        'Le conducteur a dû supprimer le trajet ' . $nomTrajet . ' prévu le ' . $trip->departure_time->format('d/m/Y à H:i') . '. Ta réservation est donc annulée.'
                    );
                }
            }

            $this->Flash->success('Trajet supprimé et passagers prévenus par mail.');
        } else {
            $this->Flash->error('Suppression impossible.');
        }

        return $this->redirect(['action' => 'mesTrajets']);
    }

    public function voir($id)
    {
        $uid = $this->request->getSession()->read('Auth.user_id');
        if (!$uid) {
            return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
        }
        $this->viewBuilder()->setLayout('accueil');

        $trip = $this->fetchTable('Trips')->find()
            ->contain(['Drivers', 'Bookings'])
            ->where(['Trips.id' => $id])
            ->first();

        if (!$trip) {
            $this->Flash->error('Trajet introuvable.');
            return $this->redirect(['controller' => 'Accueil', 'action' => 'gotomain']);
        }

        $prises = collection($trip->bookings)->sumOf('seats');
        $restantes = $trip->seats - $prises;
        $dejaReserve = collection($trip->bookings)->some(fn($b) => $b->passenger_id == $uid);

        $this->set(compact('trip', 'restantes', 'dejaReserve', 'uid'));
    }

    public function reserver($id)
    {
        $this->request->allowMethod(['post']);
        $uid = $this->request->getSession()->read('Auth.user_id');
        if (!$uid) {
            return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
        }

        $trips = $this->fetchTable('Trips');
        $trip = $trips->find()->contain(['Bookings', 'Drivers'])->where(['Trips.id' => $id])->first();
        $places = $this->request->getData('seats');

        if (!$trip) {
            $this->Flash->error('Trajet introuvable.');
            return $this->redirect(['controller' => 'Accueil', 'action' => 'gotomain']);
        }

        $bookings = $this->fetchTable('Bookings');
        $booking = $bookings->newEntity([
            'trip_id' => $trip->id,
            'passenger_id' => $uid,
            'seats' => $places,
            'status' => 'confirmed',
        ]);

        if ($bookings->save($booking)) {
            $this->Flash->success('Place réservée !');

            if ($trip->driver && $trip->driver->email) {
                try {
                    (new Mailer('default'))
                        ->setFrom(['baptiste.lechat@isen-ouest.yncrea.fr' => 'Covoit\'ISEN'])
                        ->setTo($trip->driver->email)
                        ->setSubject('Nouvelle réservation sur ton trajet')
                        ->deliver('Un passager a réservé ' . $places . ' place(s) sur ton trajet '
                            . $trip->departure_city . ' → ' . $trip->arrival_city . '.');
                } catch (\Exception $e) {
                    $this->Flash->error('Réservation faite, mais le mail n\'a pas pu partir : ' . $e->getMessage());
                }
            }
        } else {
            $errors = $booking->getErrors();
            $first = reset($errors);
            $this->Flash->error(is_array($first) ? (string)(reset($first) ?: 'Réservation impossible.') : 'Réservation impossible.');
        }

        return $this->redirect(['action' => 'voir', $id]);
    }

    public function annuler($id)
    {
        $this->request->allowMethod(['post']);

        $session = $this->request->getSession();
        $uid = $session->read('Auth.user_id');
        if (!$uid) {
            return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
        }

        $bookings = $this->fetchTable('Bookings');
        $booking = $bookings->find()
            ->contain(['Trips' => ['Drivers']])
            ->where(['Bookings.id' => $id, 'Bookings.passenger_id' => $uid])
            ->first();

        if (!$booking) {
            $this->Flash->error('Réservation introuvable.');
            return $this->redirect(['action' => 'mesTrajets']);
        }

        if (!$bookings->delete($booking)) {
            $this->Flash->error('Annulation impossible.');
            return $this->redirect(['action' => 'mesTrajets']);
        }

        $this->Flash->success('Réservation annulée.');

        $trajet = $booking->trip->departure_city . ' → ' . $booking->trip->arrival_city;

        $this->envoyerMail(
            $booking->trip->driver->email ?? null,
            'Réservation annulée',
            'Un passager a annulé ' . $booking->seats . ' place(s) sur ton trajet ' . $trajet . '.'
        );

        $this->envoyerMail(
            $session->read('Auth.email'),
            'Annulation confirmée',
            'Ta réservation de ' . $booking->seats . ' place(s) sur le trajet ' . $trajet . ' a bien été annulée.'
        );

        return $this->redirect(['action' => 'mesTrajets']);
    }

    private function envoyerMail(?string $destinataire, string $sujet, string $texte): void
    {
        if (!$destinataire) {
            return;
        }
        try {
            (new Mailer('default'))
                ->setFrom(['baptiste.lechat@isen-ouest.yncrea.fr' => 'Covoit\'ISEN'])
                ->setTo($destinataire)
                ->setSubject($sujet)
                ->deliver($texte);
        } catch (\Exception $e) {
        }
    }
}