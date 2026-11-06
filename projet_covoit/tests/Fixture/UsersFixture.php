<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * UsersFixture
 */
class UsersFixture extends TestFixture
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
                'username' => 'Lorem ipsum dolor sit amet',
                'email' => 'Lorem ipsum dolor sit amet',
                'password' => 'Lorem ipsum dolor sit amet',
<<<<<<< HEAD
                'email_verified_at' => '2026-11-06 15:15:04',
                'verification_code_hash' => 'Lorem ipsum dolor sit amet',
                'verification_expires' => '2026-11-06 15:15:04',
                'verification_attempts' => 1,
                'verification_sent_at' => '2026-11-06 15:15:04',
                'created' => '2026-11-06 15:15:04',
                'modified' => '2026-11-06 15:15:04',
=======
                'email_verified_at' => '2026-11-06 14:19:06',
                'verification_code_hash' => 'Lorem ipsum dolor sit amet',
                'verification_expires' => '2026-11-06 14:19:06',
                'verification_attempts' => 1,
                'verification_sent_at' => '2026-11-06 14:19:06',
                'created' => '2026-11-06 14:19:06',
                'modified' => '2026-11-06 14:19:06',
>>>>>>> 15f6bf94e0f4d925f729b41b88589fcc7ba42883
            ],
        ];
        parent::init();
    }
}
