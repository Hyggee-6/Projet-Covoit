<?php
declare(strict_types=1);

namespace App\Controller;

class AccueilController extends AppController
{
    //envoie vers la page d'accueil
    public function gotomain()
    {
        //verifie si l'utilisateur est connecté, sinon redirige vers la page de connexion
        if (!$this->request->getSession()->read('Auth.user_id')) {
            return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
        }
        //met le layout accueil si connecté
        $this->viewBuilder()->setLayout('accueil');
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