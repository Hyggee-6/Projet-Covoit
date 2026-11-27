<?php
declare(strict_types=1);

namespace App\Controller\Api;

class TripsController extends ApiController
{
    public function mine(): void
    {
        $user = $this->currentUser();
        if ($user === null) {
            return;
        }

        $trips = $this->fetchTable('Trips')->find()
            ->where(['Trips.driver_id' => $user->id])
            ->orderBy(['Trips.departure_time' => 'DESC', 'Trips.id' => 'DESC']);
        $data = [];
        foreach ($trips as $trip) {
            $data[] = $this->tripData($trip);
        }
        $this->success($data);
    }

    public function mineDetail(string $id): void
    {
        $user = $this->currentUser();
        if ($user === null) {
            return;
        }

        $trip = $this->fetchTable('Trips')->find()
            ->where(['Trips.id' => $id, 'Trips.driver_id' => $user->id])->first();
        if ($trip === null) {
            $this->failure(404, 'NOT_FOUND', 'Trajet introuvable.');
            return;
        }

        $this->success($this->tripData($trip));
    }
    private const WRITE_FIELDS = ['departure_city', 'arrival_city', 'departure_time', 'arrival_time', 'seats'];

    public function create(): void
    {
        $this->getRequest()->allowMethod(['post']);
        $user = $this->currentUser();
        if ($user === null) {
            return;
        }
        $data = $this->tripWriteData();
        if ($data === null) {
            return;
        }
        $data['driver_id'] = $user->id;
        $trips = $this->fetchTable('Trips');
        $trip = $trips->newEntity($data, ['associated' => []]);
        if ($trip->hasErrors()) {
            $this->failure(422, 'INVALID_DATA', 'Champs invalides.', $trip->getErrors());
        } elseif (!$trips->save($trip, ['associated' => []])) {
            $this->failure(409, 'TRIP_CONFLICT', 'Le trajet ne peut pas être enregistré.', $trip->getErrors());
        } else {
            $this->success($this->tripData($trip), 201);
        }
    }

    public function update(string $id): void
    {
        $this->getRequest()->allowMethod(['patch']);
        $user = $this->currentUser();
        if ($user === null) {
            return;
        }
        $trips = $this->fetchTable('Trips');
        $trip = $trips->find()->where(['Trips.id' => $id, 'Trips.driver_id' => $user->id])->first();
        if ($trip === null) {
            $this->failure(404, 'NOT_FOUND', 'Trajet introuvable.');
            return;
        }
        $data = $this->tripWriteData();
        if ($data === null) {
            return;
        }
        $trip = $trips->patchEntity($trip, $data, ['associated' => []]);
        if ($trip->hasErrors()) {
            $this->failure(422, 'INVALID_DATA', 'Champs invalides.', $trip->getErrors());
        } elseif (!$trips->save($trip, ['associated' => []])) {
            $this->failure(409, 'TRIP_CONFLICT', 'Le trajet ne peut pas être modifié.', $trip->getErrors());
        } else {
            $this->success($this->tripData($trip));
        }
    }

    public function remove(string $id): void
    {
        $this->getRequest()->allowMethod(['delete']);
        $user = $this->currentUser();
        if ($user === null) {
            return;
        }
        $trips = $this->fetchTable('Trips');
        $trip = $trips->find()->where(['Trips.id' => $id, 'Trips.driver_id' => $user->id])->first();
        if ($trip === null) {
            $this->failure(404, 'NOT_FOUND', 'Trajet introuvable.');
        } elseif (!$trips->delete($trip)) {
            $this->failure(409, 'TRIP_CONFLICT', 'Le trajet ne peut pas être supprimé.', $trip->getErrors());
        } else {
            $this->success(['id' => (int)$id, 'deleted' => true]);
        }
    }

    private function tripWriteData(): ?array
    {
        $data = $this->writeData(self::WRITE_FIELDS);
        if ($data === null) {
            return null;
        }
        foreach (['departure_city', 'arrival_city'] as $field) {
            if (array_key_exists($field, $data) && (!is_string($data[$field]) || trim($data[$field]) === '')) {
                $this->failure(422, 'INVALID_DATA', 'Ville invalide.', [$field => 'Texte non vide attendu.']);
                return null;
            }
        }
        foreach (['departure_time', 'arrival_time'] as $field) {
            if (!array_key_exists($field, $data)) {
                continue;
            }
            // Entrée ISO 8601 avec fuseau explicite ; conversion vers le fuseau de l’application.
            $value = $data[$field];
            if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}(?:Z|[+-]\d{2}:\d{2})$/D', $value)) {
                $this->failure(422, 'INVALID_DATA', 'Date ISO 8601 avec fuseau obligatoire.', [$field => 'Format invalide.']);
                return null;
            }
            try {
                $date = new \DateTimeImmutable($value);
                $errors = \DateTimeImmutable::getLastErrors();
                if ($errors !== false && ($errors['warning_count'] || $errors['error_count'])) {
                    throw new \InvalidArgumentException('Date invalide.');
                }
                $data[$field] = $date->setTimezone(new \DateTimeZone(date_default_timezone_get()))->format('Y-m-d H:i:s');
            } catch (\Exception $exception) {
                $this->failure(422, 'INVALID_DATA', 'Date invalide.', [$field => 'Date invalide.']);
                return null;
            }
        }
        return $data;
    }
}
