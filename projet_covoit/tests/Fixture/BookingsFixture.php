<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * BookingsFixture
 */
class BookingsFixture extends TestFixture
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
                'seats' => 1,
                'status' => 'Lorem ipsum dolor sit amet',
                'created' => '2026-11-06 14:19:19',
                'modified' => '2026-11-06 14:19:19',
                'trip_id' => 1,
                'passenger_id' => 1,
            ],
        ];
        parent::init();
    }
}
