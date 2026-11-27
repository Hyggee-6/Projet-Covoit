<?php
/**
 * Routes configuration.
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * It's loaded within the context of `Application::routes()` method which
 * receives a `RouteBuilder` instance `$routes` as method argument.
 *
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

/*
 * This file is loaded in the context of the `Application` class.
 * So you can use `$this` to reference the application class instance
 * if required.
 */
return function (RouteBuilder $routes): void {
    /*
     * The default class to use for all routes
     *
     * The following route classes are supplied with CakePHP and are appropriate
     * to set as the default:
     *
     * - Route
     * - InflectedRoute
     * - DashedRoute
     *
     * If no call is made to `Router::defaultRouteClass()`, the class used is
     * `Route` (`Cake\Routing\Route\Route`)
     *
     * Note that `Route` does not do any inflections on URLs which will result in
     * inconsistently cased URLs when used with `{plugin}`, `{controller}` and
     * `{action}` markers.
     */
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        /*
         * Here, we are connecting '/' (base path) to a controller called 'Pages',
         * its action called 'display', and we pass a param to select the view file
         * to use (in this case, templates/Pages/home.php)...
         */
        #Toutes les routes pour la page de connextion
        $builder->connect('/', ['controller' => 'Connexion', 'action' => 'home']);
        $builder->connect('/connexion/envoyer-code', ['controller' => 'Connexion', 'action' => 'sendCode'])
        ->setMethods(['POST']);
        $builder->connect('/connexion/verifier', ['controller' => 'Connexion', 'action' => 'verifier']);
        $builder->connect('/connexion/valider-code', ['controller' => 'Connexion', 'action' => 'validateCode'])
        ->setMethods(['POST']);
        $builder->connect('/accueil', ['controller' => 'Accueil', 'action' => 'gotomain']);
        
        #Les routes pour naviguer sur le site
        $builder->connect('/trajets/creer', ['controller' => 'Trajets', 'action' => 'creer']);
        $builder->connect('/connexion/deconnexion', ['controller' => 'Connexion', 'action' => 'logout']);
        $builder->connect('/trajets/mes-trajets', ['controller' => 'Trajets', 'action' => 'mesTrajets']);
        $builder->connect('/profil', ['controller' => 'Users', 'action' => 'profile']);
        $builder->connect('/profil', ['controller' => 'Accueil', 'action' => 'profil']);
        $builder->connect('/trajets/mes-trajets', ['controller' => 'Trajets', 'action' => 'mesTrajets']);

        #Route pour lancer la recherche de trajets
        $builder->connect('/trajets/rechercher', ['controller' => 'Trajets', 'action' => 'rechercher']);

        #Routes pour les actions sur les trajets
        $builder->connect('/trajets/modifier/{id}', ['controller' => 'Trajets', 'action' => 'modifier'])
            ->setPatterns(['id' => '\d+'])->setPass(['id']);
        $builder->connect('/trajets/supprimer/{id}', ['controller' => 'Trajets', 'action' => 'supprimer'])
            ->setPatterns(['id' => '\d+'])->setPass(['id']);
        $builder->connect('/trajets/voir/{id}', ['controller' => 'Trajets', 'action' => 'voir'])
            ->setPatterns(['id' => '\d+'])->setPass(['id']);
        $builder->connect('/trajets/reserver/{id}', ['controller' => 'Trajets', 'action' => 'reserver'])
            ->setPatterns(['id' => '\d+'])->setPass(['id']);
        $builder->connect('/trajets/annuler/{id}', ['controller' => 'Trajets', 'action' => 'annuler'])
            ->setPatterns(['id' => '\d+'])->setPass(['id']);




        /*
         * ...and connect the rest of 'Pages' controller's URLs.
         */
        $builder->connect('/pages/*', 'Pages::display');

        /*
         * Connect catchall routes for all controllers.
         *
         * The `fallbacks` method is a shortcut for
         *
         * ```
         * $builder->connect('/{controller}', ['action' => 'index']);
         * $builder->connect('/{controller}/{action}/*', []);
         * ```
         *
         * It is NOT recommended to use fallback routes after your initial prototyping phase!
         * See https://book.cakephp.org/5/en/development/routing.html#fallbacks-method for more information
         */
        $builder->fallbacks();
    });

    /*
     * If you need a different set of middleware or none at all,
     * open new scope and define routes there.
     *
     * ```
     * $routes->scope('/api', function (RouteBuilder $builder): void {
     *     // No $builder->applyMiddleware() here.
     *
     *     // Parse specified extensions from URLs
     *     // $builder->setExtensions(['json', 'xml']);
     *
     *     // Connect API actions here.
     * });
     * ```
     */
};
