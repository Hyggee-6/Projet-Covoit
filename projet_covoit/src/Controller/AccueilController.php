<?php
declare(strict_types=1);

namespace App\Controller;

class AccueilController extends AppController
{
    public function gotomain()
    {
        // Si pas connecté, retour à la page de connexion
        if (!$this->request->getSession()->read('Auth.user_id')) {
            return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
        }

        // On utilise le layout "site" (celui avec le bandeau)
        $this->viewBuilder()->setLayout('accueil');
    }
}