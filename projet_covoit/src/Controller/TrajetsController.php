<?php
declare(strict_types=1);

namespace App\Controller;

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
            $data['driver_id'] = $session->read('Auth.user_id'); // jamais celui du formulaire

            $trip = $trips->newEntity($data);

            // L'arrivée doit être après le départ
            if ($trip->departure_time && $trip->arrival_time && $trip->arrival_time <= $trip->departure_time) {
                $trip->setError('arrival_time', 'L\'arrivée doit être après le départ.');
            }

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

        // 1. Les trajets que j'ai créés (je suis le conducteur)
        $mesTrajets = $this->fetchTable('Trips')->find()
            ->contain(['Bookings'])
            ->where(['Trips.driver_id' => $uid])
            ->orderBy(['Trips.departure_time' => 'DESC'])
            ->all();

        // 2. Les trajets que j'ai réservés (je suis le passager)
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

        if (!$trip) {
            $this->Flash->error('Trajet introuvable.');
            return $this->redirect(['action' => 'mesTrajets']);
        }

        if ($this->request->is(['post', 'put'])) {
            $trip = $trips->patchEntity($trip, $this->request->getData(), [
                'fields' => ['departure_city', 'arrival_city', 'departure_time', 'arrival_time', 'seats'],
            ]);

            // Pas moins de places que celles déjà réservées
            $prises = collection($trip->bookings)->sumOf('seats');
            if ((int)$trip->seats < $prises) {
                $trip->setError('seats', "Il y a déjà $prises place(s) réservée(s).");
            }
            if ($trip->departure_time && $trip->arrival_time && $trip->arrival_time <= $trip->departure_time) {
                $trip->setError('arrival_time', 'L\'arrivée doit être après le départ.');
            }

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

        $trips = $this->fetchTable('Trips');
        $trip = $trips->find()
            ->where(['Trips.id' => $id, 'Trips.driver_id' => $uid])
            ->contain(['Bookings'])
            ->first();

        if (!$trip) {
            $this->Flash->error('Trajet introuvable.');
        } elseif (!empty($trip->bookings)) {
            // La base interdit de supprimer un trajet qui a des réservations
            $this->Flash->error('Impossible : des passagers ont déjà réservé ce trajet.');
        } elseif ($trips->delete($trip)) {
            $this->Flash->success('Trajet supprimé.');
        } else {
            $this->Flash->error('Suppression impossible.');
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

        // Est-ce que j'ai déjà réservé ce trajet ?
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
        $trip = $trips->find()->contain(['Bookings'])->where(['Trips.id' => $id])->first();
        $places = (int)$this->request->getData('seats');

        if (!$trip) {
            $this->Flash->error('Trajet introuvable.');
            return $this->redirect(['controller' => 'Accueil', 'action' => 'gotomain']);
        }

        $restantes = $trip->seats - collection($trip->bookings)->sumOf('seats');
        $dejaReserve = collection($trip->bookings)->some(fn($b) => $b->passenger_id == $uid);

        if ($trip->driver_id == $uid) {
            $this->Flash->error('Tu ne peux pas réserver ton propre trajet.');
        } elseif ($dejaReserve) {
            $this->Flash->error('Tu as déjà réservé ce trajet.');
        } elseif ($places < 1 || $places > $restantes) {
            $this->Flash->error('Nombre de places invalide.');
        } else {
            $bookings = $this->fetchTable('Bookings');
            $booking = $bookings->newEntity([
                'trip_id' => $trip->id,
                'passenger_id' => $uid,
                'seats' => $places,
                'status' => 'confirmed',
            ]);
            if ($bookings->save($booking)) {
                $this->Flash->success('Place réservée !');
            } else {
                $this->Flash->error('Réservation impossible.');
            }
        }

        return $this->redirect(['action' => 'voir', $id]);
    }
}