<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Mailer\Mailer;

class TrajetsController extends AppController
{
    public function creer()
    {
        //Vérifie si l'utilisateur est connecté, sinon redirige vers la page de connexion
        $session = $this->request->getSession();
        if (!$session->read('Auth.user_id')) {
            return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
        }
        $this->viewBuilder()->setLayout('accueil');

        //Création d'un nouveau trajet
        $trips = $this->fetchTable('Trips');
        $trip = $trips->newEmptyEntity();

        // Si le formulaire est soumis, on tente de sauvegarder le trajet
        if ($this->request->is('post')) {
            $data = $this->request->getData();
            $data['driver_id'] = $session->read('Auth.user_id'); // jamais celui du formulaire

            // On crée une entité Trip à partir des données du formulaire
            $trip = $trips->newEntity($data, [
                'fields' => ['departure_city', 'arrival_city', 'departure_time', 'arrival_time', 'seats', 'driver_id'],
                'associated' => [],
            ]);

            // On tente de sauvegarder le trajet
            if (!$trip->getErrors() && $trips->save($trip)) {
                $this->Flash->success('Trajet ajouté !');
                return $this->redirect(['controller' => 'Accueil', 'action' => 'gotomain']);
            }
            $this->Flash->error('Le trajet n\'a pas pu être enregistré, vérifie les champs.');
        }

        $this->set(compact('trip'));
    }
    // Liste des trajets que j'ai créés
    public function mesTrajets()
    {
        $uid = $this->request->getSession()->read('Auth.user_id');
        if (!$uid) {
            return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
        }
        $this->viewBuilder()->setLayout('accueil');

        //Les trajets que j'ai créés
        $mesTrajets = $this->fetchTable('Trips')->find()
            ->contain(['Bookings'])
            ->where(['Trips.driver_id' => $uid])
            ->orderBy(['Trips.departure_time' => 'DESC'])
            ->all();

        //Les trajets que j'ai réservés
        $mesReservations = $this->fetchTable('Bookings')->find()
            ->contain(['Trips' => ['Drivers']])
            ->where(['Bookings.passenger_id' => $uid])
            ->orderBy(['Trips.departure_time' => 'DESC'])
            ->all();

        $this->set(compact('mesTrajets', 'mesReservations'));
    }

    // Modifier un de mes trajets
    public function modifier($id)
    {
        $uid = $this->request->getSession()->read('Auth.user_id');
        if (!$uid) {
            return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
        }
        $this->viewBuilder()->setLayout('accueil');

        $trips = $this->fetchTable('Trips');
        // Le trajet doit m'appartenir, sinon on refuse
        $trip = $trips->find()
            ->where(['Trips.id' => $id, 'Trips.driver_id' => $uid])
            ->contain(['Bookings'])
            ->first();

        // Si le trajet n'existe pas ou ne m'appartient pas, on redirige vers mes trajets
        if (!$trip) {
            $this->Flash->error('Trajet introuvable.');
            return $this->redirect(['action' => 'mesTrajets']);
        }

        // Si le formulaire est soumis, on tente de sauvegarder les modifications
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

    // Supprimer un de mes trajets
    public function supprimer($id)
    {
        $this->request->allowMethod(['post']);
        $uid = $this->request->getSession()->read('Auth.user_id');

        // Le trajet doit m'appartenir, sinon on refuse
        $trips = $this->fetchTable('Trips');
        $trip = $trips->find()
            ->where(['Trips.id' => $id, 'Trips.driver_id' => $uid])
            ->contain(['Bookings'])
            ->first();

        // Si le trajet n'existe pas ou ne m'appartient pas, on redirige vers mes trajets sinon suppression
        if (!$trip) {
            $this->Flash->error('Trajet introuvable.');
        } elseif ($trips->delete($trip)) {
            $this->Flash->success('Trajet supprimé.');
        } else {
            $this->Flash->error(array_values($trip->getError('id'))[0] ?? 'Suppression impossible.');
        }

        return $this->redirect(['action' => 'mesTrajets']);
    }
    // Fiche détail d'un trajet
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

        // Places déjà prises et restantes
        $prises = collection($trip->bookings)->sumOf('seats');
        $restantes = $trip->seats - $prises;

        // Est-ce que j'ai déjà réservé ce trajet
        $dejaReserve = collection($trip->bookings)->some(fn($b) => $b->passenger_id == $uid);

        $this->set(compact('trip', 'restantes', 'dejaReserve', 'uid'));
    }

    // Réserver des places sur un trajet
    public function reserver($id)
    {
        $this->request->allowMethod(['post']);
        $uid = $this->request->getSession()->read('Auth.user_id');
        if (!$uid) {
            return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
        }

        $trips = $this->fetchTable('Trips');
        // 'Drivers' ajouté : sans lui, $trip->driver est null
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

            // Mail au conducteur (seulement si on a son adresse)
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
    // Annuler une de mes réservations
    public function annuler($id)
    {
        $this->request->allowMethod(['post']);

        // Il faut être connecté
        $session = $this->request->getSession();
        $uid = $session->read('Auth.user_id');
        if (!$uid) {
            return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
        }

        // La réservation doit être la mienne, sinon on refuse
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

        // Texte commun aux deux mails
        $trajet = $booking->trip->departure_city . ' → ' . $booking->trip->arrival_city;

        // Mail au conducteur
        $this->envoyerMail(
            $booking->trip->driver->email ?? null,
            'Réservation annulée',
            'Un passager a annulé ' . $booking->seats . ' place(s) sur ton trajet ' . $trajet . '.'
        );

        // Mail de confirmation à celui qui a annulé
        $this->envoyerMail(
            $session->read('Auth.email'),
            'Annulation confirmée',
            'Ta réservation de ' . $booking->seats . ' place(s) sur le trajet ' . $trajet . ' a bien été annulée.'
        );

        return $this->redirect(['action' => 'mesTrajets']);
    }

    // Envoie un mail simple. Si ça échoue, on ignore : l'annulation est déjà faite.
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
            // Mail non envoyé : sans gravité
        }
    }
}