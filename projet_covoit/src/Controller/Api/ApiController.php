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

    protected function success(array $data, int $status = 200): void
    {
        $this->setResponse($this->getResponse()->withStatus($status));
        $this->set(['data' => $data, 'error' => null]);
    }

    protected function failure(int $status, string $code, string $message, array $details = []): void
    {
        $this->setResponse($this->getResponse()->withStatus($status));
        $error = ['code' => $code, 'message' => $message];
        if ($details !== []) {
            $error['details'] = $details;
        }
        $this->set(['data' => null, 'error' => $error]);
    }

    // Les champs d'identité, les associations et les timestamps sont exclusivement gérés côté serveur.
    protected function writeData(array $allowed): ?array
    {
        $body = $this->getRequest()->getData();
        if (!is_array($body) || $body === [] || array_diff(array_keys($body), $allowed)) {
            $this->failure(422, 'INVALID_DATA', 'Le corps doit contenir uniquement les champs autorisés.');
            return null;
        }
        return $body;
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
