<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class ApiTripsFixture extends TestFixture
{
    public string $table = 'trips';

    public array $records = [
        [
            'id' => 1,
            'departure_city' => 'Nantes',
            'arrival_city' => 'Carquefou',
            'departure_time' => '2026-12-01 08:00:00',
            'arrival_time' => '2026-12-01 08:30:00',
            'seats' => 3,
            'driver_id' => 1,
            'created' => '2026-11-06 09:00:00',
            'modified' => '2026-11-06 09:00:00',
        ],
        [
            'id' => 2,
            'departure_city' => 'Nantes',
            'arrival_city' => 'Carquefou',
            'departure_time' => '2026-12-01 08:00:00',
            'arrival_time' => '2026-12-01 08:30:00',
            'seats' => 3,
            'driver_id' => 2,
            'created' => '2026-11-06 09:00:00',
            'modified' => '2026-11-06 09:00:00',
        ],
    ];
}
