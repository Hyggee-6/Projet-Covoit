<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\I18n\DateTime;
use Cake\Mailer\Mailer;

class ConnexionController extends AppController
{
    //affiche la page de connexion
    public function home(): void
    {
    }
    //affiche la page de vérification 
    public function verifier(): void
    {
    }
    //genere un code et l'envoie par mail
    public function sendCode()
    {
        $this->request->allowMethod(['post']);
        //recupere l'email 
        $email = $this->request->getData('email');
        //verifie que l'email est bien de l'isen
        if (!str_ends_with($email, '@isen-ouest.yncrea.fr')) {
            $this->Flash->error('Seules les adresses mail de l\'ISEN sont autorisées.');
            return $this->redirect(['action' => 'home']);
        }
        //verifie si l'utilisateur existe dans la table sinon le crée
        $users = $this->fetchTable('Users');
        $user = $users->find()->where(['email' => $email])->first();
        if (!$user) {
            $user = $users->newEmptyEntity();
            $user->email = $email;
            $user->username = strstr($email, '@', true);
            //genere un mot de passe le temps de remplir la table
            $user->password = bin2hex(random_bytes(16)); 
        }

        //initilaise tous les champs du mot de passe : temps, date d'envoie, code et nombre d'essais
        $code = (string)random_int(100000, 999999);
        $user->verification_code_hash = password_hash($code, PASSWORD_DEFAULT);
        $user->verification_expires = new DateTime('+10 minutes');
        $user->verification_sent_at = new DateTime();
        $user->verification_attempts = 0;
        $users->saveOrFail($user);

        //envoie le code par mail et renvoi une erreur s'il n'y arrive pas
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

        //sauvegarde l'email et redirige vers la page de verification du code
        $this->request->getSession()->write('Auth.email', $email);
        return $this->redirect(['action' => 'verifier']);
    }
    //verifie le code saisi par l'utilisateur 
    public function validateCode()
    {
        $this->request->allowMethod(['post']);
        //recupere les données : mail et code
        $session = $this->request->getSession();
        $code = trim((string)$this->request->getData('otp'));

        //cherche l'utilisateur en fonction du mail
        $users = $this->fetchTable('Users');
        $user = $users->find()->where(['email' => $session->read('Auth.email')])->first();

        //verifie si lu'utilisateur existe, si le code est expiré ou si le code n'est pas bon
        if (!$user || !$user->verification_code_hash || $user->verification_expires < new DateTime()) {
            $this->Flash->error('Code expiré, redemande-en un.');
            return $this->redirect(['action' => 'home']);
        }

        // verifie si le code est correct
        if (!password_verify($code, $user->verification_code_hash)) {
            $this->Flash->error('Code incorrect.');
            return $this->redirect(['action' => 'verifier']);
        }

        //si le code est correct on vide la table
        $user->verification_code_hash = null;
        $user->verification_expires = null;
        $user->email_verified_at = new DateTime();
        $users->save($user);

        //enregistre l'id et connecte l'utilisateur
        $session->write('Auth.user_id', $user->id);
        return $this->redirect(['controller' => 'Accueil', 'action' => 'gotomain']);
    }
}