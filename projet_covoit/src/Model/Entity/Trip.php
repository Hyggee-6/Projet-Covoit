<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Trip Entity
 *
 * @property int $id
 * @property string $departure_city
 * @property string $arrival_city
 * @property \Cake\I18n\DateTime $departure_time
 * @property \Cake\I18n\DateTime $arrival_time
 * @property int $seats
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property int $driver_id
 *
 * @property \App\Model\Entity\User $driver
 * @property \App\Model\Entity\Booking[] $bookings
 */
class Trip extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'departure_city' => true,
        'arrival_city' => true,
        'departure_time' => true,
        'arrival_time' => true,
        'seats' => true,
        'created' => true,
        'modified' => true,
        'driver_id' => true,
        'driver' => true,
        'bookings' => true,
    ];
}
