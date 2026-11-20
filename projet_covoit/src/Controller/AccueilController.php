<?php
declare(strict_types=1);

namespace App\Controller;

class AccueilController extends AppController
{
    public function gotomain()
    {
        if (!$this->request->getSession()->read('Auth.user_id')) {
            return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
        }
        $this->viewBuilder()->setLayout('accueil');
    }
    public function logout()
    {
        $this->request->allowMethod(['post']);
        $this->request->getSession()->destroy();
        return $this->redirect(['controller' => 'Connexion', 'action' => 'home']);
    }
}