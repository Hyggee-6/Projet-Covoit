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

    // Étape 1 : l'utilisateur donne son mail, on lui envoie un code
    public function sendCode()
    {
        $this->request->allowMethod(['post']);
        $email = strtolower(trim((string)$this->request->getData('email')));

        // Seulement les mails ISEN
        if (!str_ends_with($email, '@isen-ouest.yncrea.fr')) {
            $this->Flash->error('Seules les adresses @isen-ouest.yncrea.fr sont autorisées.');
            return $this->redirect(['action' => 'home']);
        }

        // On cherche l'utilisateur, sinon on le crée
        $users = $this->fetchTable('Users');
        $user = $users->find()->where(['email' => $email])->first();
        if (!$user) {
            $user = $users->newEmptyEntity();
            $user->email = $email;
            $user->username = strstr($email, '@', true);
            $user->password = bin2hex(random_bytes(16)); // colonne obligatoire
        }

        // On génère le code et on stocke son hash en base (valable 10 min)
        $code = (string)random_int(100000, 999999);
        $user->verification_code_hash = password_hash($code, PASSWORD_DEFAULT);
        $user->verification_expires = new DateTime('+10 minutes');
        $user->verification_sent_at = new DateTime();
        $user->verification_attempts = 0;
        $users->saveOrFail($user);

        // Envoi du mail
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

    // Étape 2 : l'utilisateur tape le code reçu
    public function validateCode()
    {
        $this->request->allowMethod(['post']);
        $session = $this->request->getSession();
        $code = trim((string)$this->request->getData('otp'));

        $users = $this->fetchTable('Users');
        $user = $users->find()->where(['email' => $session->read('Auth.email')])->first();

        // Pas de code en attente, ou code expiré
        if (!$user || !$user->verification_code_hash || $user->verification_expires < new DateTime()) {
            $this->Flash->error('Code expiré, redemande-en un.');
            return $this->redirect(['action' => 'home']);
        }

        // Mauvais code
        if (!password_verify($code, $user->verification_code_hash)) {
            $this->Flash->error('Code incorrect.');
            return $this->redirect(['action' => 'verifier']);
        }

        // Bon code : on le supprime et on connecte l'utilisateur
        $user->verification_code_hash = null;
        $user->verification_expires = null;
        $user->email_verified_at = new DateTime();
        $users->save($user);

        $session->write('Auth.user_id', $user->id);
        return $this->redirect(['controller' => 'Accueil', 'action' => 'gotomain']);
    }
}