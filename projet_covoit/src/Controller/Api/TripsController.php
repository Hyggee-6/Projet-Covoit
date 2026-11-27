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
}
