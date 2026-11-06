<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class Initial extends BaseMigration
{
    /**
     * Up Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/5/guides/writing-migrations/migration-methods.html#the-up-method
     *
     * @return void
     */
    public function up(): void
    {
        $this->table('bookings')
            ->addColumn('seats', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('status', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('trip_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('passenger_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->create();

        $this->table('trips')
            ->addColumn('departure_city', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('arrival_city', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('departure_time', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('arrival_time', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('seats', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('driver_id', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->create();

        $this->table('users')
            ->addColumn('username', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('email', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('password', 'string', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('email_verified_at', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('verification_code_hash', 'string', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('verification_expires', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('verification_attempts', 'integer', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('verification_sent_at', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => true,
            ])
            ->addColumn('created', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addColumn('modified', 'datetime', [
                'default' => null,
                'limit' => null,
                'null' => false,
            ])
            ->addIndex(
                $this->index('email')
                    ->setName('users_email_unique')
                    ->setType('unique')
            )
            ->addIndex(
                $this->index('username')
                    ->setName('users_username_unique')
                    ->setType('unique')
)
            ->create();

        $this->table('bookings')
            ->addForeignKey(
                $this->foreignKey('passenger_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('bookings_users0_FK')
            )
            ->addForeignKey(
                $this->foreignKey('trip_id')
                    ->setReferencedTable('trips')
                    ->setReferencedColumns('id')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('bookings_trips_FK')
            )
            ->update();

        $this->table('trips')
            ->addForeignKey(
                $this->foreignKey('driver_id')
                    ->setReferencedTable('users')
                    ->setReferencedColumns('id')
                    ->setDelete('NO_ACTION')
                    ->setUpdate('NO_ACTION')
                    ->setName('trips_users_FK')
            )
            ->update();
    }

    /**
     * Down Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/5/guides/writing-migrations/migration-methods.html#the-down-method
     *
     * @return void
     */
    public function down(): void
    {
        $this->table('bookings')
            ->dropForeignKey(
                'passenger_id'
            )
            ->dropForeignKey(
                'trip_id'
            )->save();

        $this->table('trips')
            ->dropForeignKey(
                'driver_id'
            )->save();

        $this->table('bookings')->drop()->save();
        $this->table('trips')->drop()->save();
        $this->table('users')->drop()->save();
    }
}
