<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Bookings Model
 *
 * @property \App\Model\Table\TripsTable&\Cake\ORM\Association\BelongsTo $Trips
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Passengers
 *
 * @method \App\Model\Entity\Booking newEmptyEntity()
 * @method \App\Model\Entity\Booking newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Booking> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Booking get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Booking findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Booking patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Booking> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Booking|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Booking saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Booking>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Booking>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Booking>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Booking> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Booking>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Booking>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Booking>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Booking> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class BookingsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('bookings');
        $this->setDisplayField('status');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Trips', [
            'foreignKey' => 'trip_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Passengers', [
            'foreignKey' => 'passenger_id',
            'className' => 'Users',
            'joinType' => 'INNER',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('seats')
            ->requirePresence('seats', 'create')
            ->notEmptyString('seats')->range('seats', [1, 8], 'Nombre de places invalide.');

        $validator
            ->scalar('status')
            ->requirePresence('status', 'create')
            ->notEmptyString('status');

        $validator
            ->integer('trip_id')
            ->requirePresence('trip_id', 'create')->notEmptyString('trip_id');

        $validator
            ->integer('passenger_id')
            ->requirePresence('passenger_id', 'create')->notEmptyString('passenger_id');

        return $validator;
    }

    // Le comportement existant compte toutes les réservations ; une annulation les supprime.
    public function reservedSeats(int $tripId): int
    {
        return (int)collection($this->find()->where(['trip_id' => $tripId])->all())->sumOf('seats');
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['trip_id'], 'Trips'), ['errorField' => 'trip_id']);
        $rules->add($rules->existsIn(['passenger_id'], 'Passengers'), ['errorField' => 'passenger_id']);

        $rules->addCreate(function ($booking): bool {
            $trip = $this->Trips->find()->where(['Trips.id' => $booking->trip_id])->first();
            return $trip !== null && (int)$trip->driver_id !== (int)$booking->passenger_id;
        }, 'notOwnTrip', [
            'errorField' => 'trip_id', 'message' => 'Tu ne peux pas réserver ton propre trajet.',
        ]);
        $rules->addCreate($rules->isUnique(['trip_id', 'passenger_id']), 'oneBookingPerTrip', [
            'errorField' => 'passenger_id', 'message' => 'Tu as déjà réservé ce trajet.',
        ]);
        $rules->addCreate(function ($booking): bool {
            $trip = $this->Trips->find()->where(['Trips.id' => $booking->trip_id])->first();
            return $trip !== null && (int)$booking->seats <= (int)$trip->seats - $this->reservedSeats((int)$trip->id);
        }, 'availableSeats', [
            'errorField' => 'seats', 'message' => 'Il ne reste pas assez de places.',
        ]);

        return $rules;
    }
}
