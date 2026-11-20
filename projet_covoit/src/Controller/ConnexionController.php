<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\I18n\DateTime;
use Cake\Mailer\Mailer;

class ConnexionController extends AppController
{
    public function home(): void
    {
    }

    public function verifier(): void
    {
    }

    public function sendCode()
    {
        $this->request->allowMethod(['post']);
        $email = strtolower(trim((string)$this->request->getData('email')));

        if (!str_ends_with($email, '@isen-ouest.yncrea.fr')) {
            $this->Flash->error('Seules les adresses @isen-ouest.yncrea.fr sont autorisées.');
            return $this->redirect(['action' => 'home']);
        }

        $users = $this->fetchTable('Users');
        $user = $users->find()->where(['email' => $email])->first();
        if (!$user) {
            $user = $users->newEmptyEntity();
            $user->email = $email;
            $user->username = strstr($email, '@', true);
            $user->password = bin2hex(random_bytes(16)); 
        }

        $code = (string)random_int(100000, 999999);
        $user->verification_code_hash = password_hash($code, PASSWORD_DEFAULT);
        $user->verification_expires = new DateTime('+10 minutes');
        $user->verification_sent_at = new DateTime();
        $user->verification_attempts = 0;
        $users->saveOrFail($user);

        try {
            (new Mailer('default'))
                ->setFrom(['baptiste.lechat@isen-ouest.yncrea.fr' => 'Covoit\'ISEN'])
                ->setTo($email)
                ->setSubject('Ton code Covoit\'ISEN')
                ->deliver('Ton code de connexion : ' . $code);
        } catch (\Exception $e) {
            $this->Flash->error('Erreur d\'envoi : ' . $e->getMessage());
            return $this->redirect(['action' => 'home']);
        }

        $this->request->getSession()->write('Auth.email', $email);
        return $this->redirect(['action' => 'verifier']);
    }

    public function validateCode()
    {
        $this->request->allowMethod(['post']);
        $session = $this->request->getSession();
        $code = trim((string)$this->request->getData('otp'));

        $users = $this->fetchTable('Users');
        $user = $users->find()->where(['email' => $session->read('Auth.email')])->first();

        if (!$user || !$user->verification_code_hash || $user->verification_expires < new DateTime()) {
            $this->Flash->error('Code expiré, redemande-en un.');
            return $this->redirect(['action' => 'home']);
        }

        // Mauvais code
        if (!password_verify($code, $user->verification_code_hash)) {
            $this->Flash->error('Code incorrect.');
            return $this->redirect(['action' => 'verifier']);
        }

        $user->verification_code_hash = null;
        $user->verification_expires = null;
        $user->email_verified_at = new DateTime();
        $users->save($user);

        $session->write('Auth.user_id', $user->id);
        return $this->redirect(['controller' => 'Accueil', 'action' => 'gotomain']);
    }
}