<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Response;
use Cake\I18n\DateTime; 
use Cake\Mailer\Mailer;

class ConnexionController extends AppController
{
    private const EMAIL_DOMAIN = '@isen-ouest.yncrea.fr';
    private const OTP_VALIDITY = '+10 minutes';
    private const MAX_ATTEMPTS = 5;
    private const RESEND_DELAY_SECONDS = 60;

    public function home(): void
    {
    }

    public function sendCode(): ?Response
    {
        $this->request->allowMethod(['post']);
        $email = strtolower(trim((string)$this->request->getData('email')));

        // 1. Vérification du domaine ISEN
        if (!str_ends_with($email, self::EMAIL_DOMAIN)) {
            $this->Flash->error('Seules les adresses ' . self::EMAIL_DOMAIN . ' sont autorisées.');

            return $this->redirect(['action' => 'home']);
        }

        // 2. Récupération ou création de l'utilisateur
        $usersTable = $this->fetchTable('Users');
        $user = $usersTable->find()->where(['email' => $email])->first();

        if (!$user) {
            $user = $usersTable->newEmptyEntity();
            $user->email = $email;
            $user->username = (string)strstr($email, '@', true);
            $user->password = bin2hex(random_bytes(16)); // placeholder (colonne NOT NULL)
            $user->verification_attempts = 0;
        }

        // 3. Limitation de l'envoi (1 code par minute)
        if ($user->verification_sent_at !== null) {
            $elapsed = time() - $user->verification_sent_at->getTimestamp();
            if ($elapsed < self::RESEND_DELAY_SECONDS) {
                $this->Flash->error('Veuillez patienter avant de demander un nouveau code.');

                return $this->redirect(['action' => 'verifier']);
            }
        }

        // 4. Génération et stockage du code (haché) en base
        $otpCode = (string)random_int(100000, 999999);

        $user->verification_code_hash = password_hash($otpCode, PASSWORD_DEFAULT);
        $user->verification_expires = new DateTime(self::OTP_VALIDITY);
        $user->verification_sent_at = new DateTime();
        $user->verification_attempts = 0;

        if (!$usersTable->save($user)) {
            $this->Flash->error('Impossible d\'enregistrer le code de vérification.');

            return $this->redirect(['action' => 'home']);
        }

        // 5. Envoi de l'e-mail
        try {
            $mailer = new Mailer('default');
            $mailer
                ->setFrom(['baptiste.lechat@isen-ouest.yncrea.fr' => 'Covoit\'ISEN'])
                ->setEmailFormat('text')
                ->setTo($email)
                ->setSubject('Votre code de vérification Covoit\'ISEN')
                ->deliver('Voici votre code de connexion à usage unique : ' . $otpCode
                    . "\n\nCe code est valable 10 minutes.");
        } catch (\Exception $e) {
            // Le code n'a pas été reçu : on l'invalide
            $user->verification_code_hash = null;
            $user->verification_expires = null;
            $usersTable->save($user);

            $this->Flash->error('Erreur lors de l\'envoi de l\'e-mail : ' . $e->getMessage());

            return $this->redirect(['action' => 'home']);
        }

        $this->request->getSession()->write('Auth.email', $email);
        $this->Flash->success('Un e-mail de vérification a été envoyé à ' . $email);

        return $this->redirect(['action' => 'verifier']);
    }

    // Affiche la vue templates/Connexion/verifier.php
    public function verifier(): void
    {
    }

    public function validateCode(): ?Response
    {
        $this->request->allowMethod(['post']);

        $session = $this->request->getSession();
        $email = $session->read('Auth.email');
        $userCode = trim((string)$this->request->getData('otp'));

        if (!$email) {
            $this->Flash->error('Session expirée. Veuillez redemander un code.');

            return $this->redirect(['action' => 'home']);
        }

        $usersTable = $this->fetchTable('Users');
        $user = $usersTable->find()->where(['email' => $email])->first();

        if (!$user || !$user->verification_code_hash) {
            $this->Flash->error('Aucun code en attente. Veuillez en redemander un.');

            return $this->redirect(['action' => 'home']);
        }

        if ($user->verification_attempts >= self::MAX_ATTEMPTS) {
            $this->Flash->error('Trop de tentatives. Veuillez redemander un code.');

            return $this->redirect(['action' => 'home']);
        }

        if ($user->verification_expires === null || $user->verification_expires < new DateTime()) {
            $this->Flash->error('Ce code a expiré. Veuillez en redemander un.');

            return $this->redirect(['action' => 'home']);
        }

        if ($userCode !== '' && password_verify($userCode, $user->verification_code_hash)) {
            // Code correct : on nettoie et on valide le compte
            $user->email_verified_at = new DateTime();
            $user->verification_code_hash = null;
            $user->verification_expires = null;
            $user->verification_attempts = 0;
            $usersTable->save($user);

            $session->renew();
            $session->write('Auth.user_id', $user->id);
            $session->write('Auth.email', $user->email);

            $this->Flash->success('Connexion réussie ! Bienvenue.');

            return $this->redirect(['controller' => 'Trajets', 'action' => 'rechercher']);
        }

        // Code incorrect
        $user->verification_attempts++;
        $usersTable->save($user);

        $this->Flash->error('Code de vérification incorrect. Veuillez réessayer.');

        return $this->redirect(['action' => 'verifier']);
    }
}