<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

class ApiUsersFixture extends TestFixture
{
    public string $table = 'users';

    public array $records = [
        [
            'id' => 1,
            'username' => 'etudiant1',
            'email' => 'etudiant1@isen-ouest.yncrea.fr',
            'password' => 'not-a-real-password',
            'email_verified_at' => '2026-11-06 09:00:00',
            'verification_code_hash' => 'not-a-real-code-hash',
            'verification_expires' => null,
            'verification_attempts' => 0,
            'verification_sent_at' => null,
            'created' => '2026-11-06 09:00:00',
            'modified' => '2026-11-06 09:00:00',
        ],
        [
            'id' => 2,
            'username' => 'etudiant2',
            'email' => 'etudiant2@isen-ouest.yncrea.fr',
            'password' => 'not-a-real-password',
            'email_verified_at' => '2026-11-06 09:00:00',
            'verification_code_hash' => 'not-a-real-code-hash',
            'verification_expires' => null,
            'verification_attempts' => 0,
            'verification_sent_at' => null,
            'created' => '2026-11-06 09:00:00',
            'modified' => '2026-11-06 09:00:00',
        ],
        [
            'id' => 3,
            'username' => 'etudiant3',
            'email' => 'etudiant3@isen-ouest.yncrea.fr',
            'password' => 'not-a-real-password',
            'email_verified_at' => '2026-11-06 09:00:00',
            'verification_code_hash' => 'not-a-real-code-hash',
            'verification_expires' => null,
            'verification_attempts' => 0,
            'verification_sent_at' => null,
            'created' => '2026-11-06 09:00:00',
            'modified' => '2026-11-06 09:00:00',
        ],
    ];
}
