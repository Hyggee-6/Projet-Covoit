<?php
declare(strict_types=1);

use Cake\Routing\RouteBuilder;

return static function (RouteBuilder $routes): void {
    $routes->prefix('Api', function (RouteBuilder $builder): void {
        $builder->setExtensions(['json']);
        $builder->get('/me', ['controller' => 'Users', 'action' => 'me']);
        $builder->get('/trips/mine', ['controller' => 'Trips', 'action' => 'mine']);
        $builder->get('/trips/mine/{id}', ['controller' => 'Trips', 'action' => 'mineDetail'])
            ->setPatterns(['id' => '[1-9][0-9]*'])->setPass(['id']);
        $builder->get('/bookings/mine', ['controller' => 'Bookings', 'action' => 'mine']);
        $builder->get('/bookings/mine/{id}', ['controller' => 'Bookings', 'action' => 'mineDetail'])
            ->setPatterns(['id' => '[1-9][0-9]*'])->setPass(['id']);
        $builder->post('/trips', ['controller' => 'Trips', 'action' => 'create']);
        $builder->patch('/trips/{id}', ['controller' => 'Trips', 'action' => 'update'])
            ->setPatterns(['id' => '[1-9][0-9]*'])->setPass(['id']);
        $builder->delete('/trips/{id}', ['controller' => 'Trips', 'action' => 'remove'])
            ->setPatterns(['id' => '[1-9][0-9]*'])->setPass(['id']);
        $builder->post('/bookings', ['controller' => 'Bookings', 'action' => 'create']);
        $builder->delete('/bookings/{id}', ['controller' => 'Bookings', 'action' => 'cancel'])
            ->setPatterns(['id' => '[1-9][0-9]*'])->setPass(['id']);
        // La recherche publique de trajets sera ajoutée par son responsable ici.
    });
    $routes->get('/doc', ['controller' => 'ApiDocumentation', 'action' => 'index']);
};
