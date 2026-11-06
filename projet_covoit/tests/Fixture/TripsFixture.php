<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * TripsFixture
 */
class TripsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'departure_city' => 'Lorem ipsum dolor sit amet',
                'arrival_city' => 'Lorem ipsum dolor sit amet',
                'departure_time' => '2026-11-06 14:19:14',
                'arrival_time' => '2026-11-06 14:19:14',
                'seats' => 1,
                'created' => '2026-11-06 14:19:14',
                'modified' => '2026-11-06 14:19:14',
                'driver_id' => 1,
            ],
        ];
        parent::init();
    }
}
