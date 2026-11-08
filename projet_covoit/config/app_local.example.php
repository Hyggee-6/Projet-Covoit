<?php
use function Cake\Core\env;

return [
    'debug' => true,

    'Security' => [
        'salt' => env('SECURITY_SALT', '947294290572947025739082037502'),
    ],

    'Datasources' => [
        'default' => [
            'driver' => \Cake\Database\Driver\Sqlite::class,
            'database' => ROOT . DS . 'database' . DS . 'covoit_bdd.sqlite',
        ],
    ],

    'Session' => [
        'defaults' => 'php',
        'cookie' => 'covoit_session',
    ],

    'EmailTransport' => [
        'default' => [
            'className' => 'Smtp',
            'host' => 'smtp.office365.com',
            'port' => 587,
            'username' => 'baptiste.lechat@isen-ouest.yncrea.fr',
            'password' => 'klgqkrkxzgfgqwmh',
            'client' => null,
            'tls' => true,
            'timeout' => 30,
        ],
    ],
];