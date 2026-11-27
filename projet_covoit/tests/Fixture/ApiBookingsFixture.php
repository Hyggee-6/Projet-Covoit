<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class ApiBookingsFixture extends TestFixture
{
    public string $table = 'bookings';

    public array $records = [
        [
            'id' => 1,
            'seats' => 1,
            'status' => 'confirmed',
            'trip_id' => 2,
            'passenger_id' => 1,
            'created' => '2026-11-06 09:00:00',
            'modified' => '2026-11-06 09:00:00',
        ],
        [
            'id' => 2,
            'seats' => 1,
            'status' => 'confirmed',
            'trip_id' => 1,
            'passenger_id' => 2,
            'created' => '2026-11-06 09:00:00',
            'modified' => '2026-11-06 09:00:00',
        ],
    ];
}
