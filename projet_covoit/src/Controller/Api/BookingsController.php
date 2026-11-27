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

    public function create(): void
    {
        $this->getRequest()->allowMethod(['post']);
        $user = $this->currentUser();
        if ($user === null) {
            return;
        }
        $data = $this->writeData(['trip_id', 'seats']);
        if ($data === null) {
            return;
        }
        $data['passenger_id'] = $user->id;
        $data['status'] = 'confirmed';
        $bookings = $this->fetchTable('Bookings');
        $booking = $bookings->newEntity($data, ['associated' => []]);
        if ($booking->hasErrors()) {
            $this->failure(422, 'INVALID_DATA', 'Champs invalides.', $booking->getErrors());
        } elseif (!$this->fetchTable('Trips')->exists(['id' => $booking->trip_id])) {
            $this->failure(404, 'NOT_FOUND', 'Trajet introuvable.');
        } elseif (!$bookings->save($booking, ['associated' => []])) {
            $this->failure(409, 'BOOKING_CONFLICT', 'La réservation est impossible.', $booking->getErrors());
        } else {
            $booking = $bookings->get($booking->id, contain: ['Trips']);
            $this->success($this->bookingData($booking), 201);
        }
    }

    public function cancel(string $id): void
    {
        $this->getRequest()->allowMethod(['delete']);
        $user = $this->currentUser();
        if ($user === null) {
            return;
        }
        $bookings = $this->fetchTable('Bookings');
        $booking = $bookings->find()->where(['Bookings.id' => $id, 'Bookings.passenger_id' => $user->id])->first();
        if ($booking === null) {
            $this->failure(404, 'NOT_FOUND', 'Réservation introuvable.');
        } elseif (!$bookings->delete($booking)) {
            $this->failure(409, 'BOOKING_CONFLICT', 'Annulation impossible.', $booking->getErrors());
        } else {
            $this->success(['id' => (int)$id, 'deleted' => true]);
        }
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
