<?php
declare(strict_types=1);

namespace App\Controller;

class AccueilController extends AppController
{
    //envoie vers la page d'accueil
    public function gotomain()
    {
        if (!$this->request->getSession()->read('Auth.user_id')) {
            return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
        }
        $this->viewBuilder()->setLayout('accueil');

        // On récupère ce que l'utilisateur a tapé dans la barre de filtrage
        $depart  = $this->request->getQuery('depart');
        $arrivee = $this->request->getQuery('arrivee');
        $heure   = $this->request->getQuery('heure');

        // On prépare la recherche dans la table des trajets
        $query = $this->fetchTable('Trips')->find();

        // Chaque filtre ne s'applique que s'il est rempli
        if (!empty($depart)) {
            $query->where(['departure_city LIKE' => '%' . $depart . '%']);
        }
        if (!empty($arrivee)) {
            $query->where(['arrival_city LIKE' => '%' . $arrivee . '%']);
        }
        if (!empty($heure)) {
            $query->where(['departure_time >=' => $heure]);
        }

        $trips = $query->orderBy(['departure_time' => 'ASC'])->all();
        $this->set(compact('trips'));
    }
    //envoie vers la page de connexion
    public function logout()
    {
        $this->request->allowMethod(['post']);
        //detruit la session et redirige vers la page de connexion
        $this->request->getSession()->destroy();
        return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
    }
    public function profil()
    {
        //verifie si l'utilisateur est connecté, sinon redirige vers la page de connexion
        if (!$this->request->getSession()->read('Auth.user_id')) {
            return $this->redirect(['controller' => 'Accueil', 'action' => 'profil']);
        }
        //met le layout accueil si connecté
        $this->viewBuilder()->setLayout('accueil');
    }
}