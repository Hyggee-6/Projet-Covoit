<?php
declare(strict_types=1);

namespace App\Controller\Api;

use App\Controller\AppController;
use App\Model\Entity\Trip;
use App\Model\Entity\User;
use Cake\View\JsonView;

abstract class ApiController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->viewBuilder()->setClassName(JsonView::class);
        $this->viewBuilder()->setOption('serialize', ['data', 'error']);
        $this->setResponse($this->getResponse()->withHeader('Cache-Control', 'private, no-store'));
    }

    // Réutilise la session créée par ConnexionController ; Auth.email seul ne suffit pas.
    protected function currentUser(): ?User
    {
        $id = filter_var($this->getRequest()->getSession()->read('Auth.user_id'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        $user = $id === false ? null : $this->fetchTable('Users')->find()
            ->select(['id', 'username', 'email', 'email_verified_at'])
            ->where(['Users.id' => $id])->first();

        if ($user === null) {
            $this->failure(401, 'UNAUTHENTICATED', 'Connectez-vous pour accéder à cette ressource.');
        }

        return $user;
    }

    protected function success(array $data): void
    {
        $this->set(['data' => $data, 'error' => null]);
    }

    protected function failure(int $status, string $code, string $message): void
    {
        $this->setResponse($this->getResponse()->withStatus($status));
        $this->set(['data' => null, 'error' => ['code' => $code, 'message' => $message]]);
    }

    // Liste explicite des champs : aucune association utilisateur ou donnée secrète n'est sérialisée.
    protected function tripData(Trip $trip): array
    {
        return [
            'id' => (int)$trip->id,
            'departure_city' => $trip->departure_city,
            'arrival_city' => $trip->arrival_city,
            'departure_time' => $trip->departure_time->format(DATE_ATOM),
            'arrival_time' => $trip->arrival_time->format(DATE_ATOM),
            'seats' => (int)$trip->seats,
        ];
    }
}
