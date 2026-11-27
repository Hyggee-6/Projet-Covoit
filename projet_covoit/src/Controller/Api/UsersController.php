<?php
declare(strict_types=1);

namespace App\Controller\Api;

class UsersController extends ApiController
{
    public function me(): void
    {
        $user = $this->currentUser();
        if ($user === null) {
            return;
        }

        $this->success([
            'id' => (int)$user->id,
            'username' => $user->username,
            'email' => $user->email,
            'email_verified' => $user->email_verified_at !== null,
        ]);
    }
}
