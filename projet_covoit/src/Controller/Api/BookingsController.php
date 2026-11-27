<?php
declare(strict_types=1);

namespace App\Controller\Api;

use App\Model\Entity\Booking;

class BookingsController extends ApiController
{
    public function mine(): void
    {
        $user = $this->currentUser();
        if ($user === null) {
            return;
        }

        $bookings = $this->fetchTable('Bookings')->find()
            ->where(['Bookings.passenger_id' => $user->id])
            ->contain(['Trips'])
            ->orderBy(['Bookings.created' => 'DESC', 'Bookings.id' => 'DESC']);
        $data = [];
        foreach ($bookings as $booking) {
            $data[] = $this->bookingData($booking);
        }
        $this->success($data);
    }

    public function mineDetail(string $id): void
    {
        $user = $this->currentUser();
        if ($user === null) {
            return;
        }

        $booking = $this->fetchTable('Bookings')->find()
            ->where(['Bookings.id' => $id, 'Bookings.passenger_id' => $user->id])
            ->contain(['Trips'])->first();
        if ($booking === null) {
            $this->failure(404, 'NOT_FOUND', 'Réservation introuvable.');
            return;
        }

        $this->success($this->bookingData($booking));
    }

    private function bookingData(Booking $booking): array
    {
        return [
            'id' => (int)$booking->id,
            'trip_id' => (int)$booking->trip_id,
            'seats' => (int)$booking->seats,
            'status' => $booking->status,
            'trip' => $booking->trip === null ? null : $this->tripData($booking->trip),
        ];
    }
}
