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

        $trips = $this->fetchTable('Trips')->find()
            ->where(['Trips.driver_id' => $uid])
            ->contain(['Bookings'])
            ->orderBy(['Trips.departure_time' => 'DESC'])
            ->all();

        $this->set(compact('trips'));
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
}