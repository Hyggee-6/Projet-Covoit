<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Booking Entity
 *
 * @property int $id
 * @property int $seats
 * @property string $status
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 * @property int $trip_id
 * @property int $passenger_id
 *
 * @property \App\Model\Entity\Trip $trip
 * @property \App\Model\Entity\User $passenger
 */
class Booking extends Entity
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
        'seats' => true,
        'status' => true,
        'created' => true,
        'modified' => true,
        'trip_id' => true,
        'passenger_id' => true,
        'trip' => true,
        'passenger' => true,
    ];
}
