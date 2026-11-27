<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Trips Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Drivers
 * @property \App\Model\Table\BookingsTable&\Cake\ORM\Association\HasMany $Bookings
 *
 * @method \App\Model\Entity\Trip newEmptyEntity()
 * @method \App\Model\Entity\Trip newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Trip> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Trip get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Trip findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Trip patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Trip> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Trip|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Trip saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Trip>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Trip>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Trip>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Trip> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Trip>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Trip>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Trip>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Trip> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class TripsTable extends Table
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

        $this->setTable('trips');
        $this->setDisplayField('departure_city');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Drivers', [
            'foreignKey' => 'driver_id',
            'className' => 'Users',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('Bookings', [
            'foreignKey' => 'trip_id',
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
            ->scalar('departure_city')
            ->requirePresence('departure_city', 'create')
            ->notEmptyString('departure_city')->maxLength('departure_city', 255);

        $validator
            ->scalar('arrival_city')
            ->requirePresence('arrival_city', 'create')
            ->notEmptyString('arrival_city')->maxLength('arrival_city', 255);

        $validator
            ->dateTime('departure_time')
            ->requirePresence('departure_time', 'create')
            ->notEmptyDateTime('departure_time');

        $validator
            ->dateTime('arrival_time')
            ->requirePresence('arrival_time', 'create')
            ->notEmptyDateTime('arrival_time');

        $validator
            ->integer('seats')
            ->requirePresence('seats', 'create')
            ->notEmptyString('seats')->range('seats', [1, 8], 'Choisissez entre 1 et 8 places.');

        $validator
            ->integer('driver_id')
            ->requirePresence('driver_id', 'create')->notEmptyString('driver_id');

        return $validator;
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
        $rules->add($rules->existsIn(['driver_id'], 'Drivers'), ['errorField' => 'driver_id']);

        $rules->add(function ($trip): bool {
            return $trip->departure_time !== null && $trip->arrival_time !== null
                && $trip->arrival_time > $trip->departure_time;
        }, 'chronologicalTimes', [
            'errorField' => 'arrival_time', 'message' => 'L’arrivée doit être après le départ.',
        ]);
        $rules->addUpdate(function ($trip): bool {
            return (int)$trip->seats >= $this->Bookings->reservedSeats((int)$trip->id);
        }, 'capacity', [
            'errorField' => 'seats', 'message' => 'La capacité ne peut pas être inférieure aux places réservées.',
        ]);
        $rules->addDelete(function ($trip): bool {
            return !$this->Bookings->exists(['trip_id' => $trip->id]);
        }, 'noBookings', [
            'errorField' => 'id', 'message' => 'Impossible : des passagers ont déjà réservé ce trajet.',
        ]);

        return $rules;
    }
}
