<?php

declare(strict_types=1);

namespace App\Core\Login;

use App\Core\Helper\Logger;
use App\Core\Login\Model\User;

/**
 * Login handler class.
 */
class LoginHandler
{
    /**
     * Try to get a user by a username and password.
     */
    public function getUserByUsernameAndPassword(string $username, string $password): ?User
    {
        $user = User::loadByUsername($username);

        if ($user === null) {
            Logger::instance()->debug('User login failed: User not found');

            return null;
        }

        if (!password_verify($password, $user->passwordHash)) {
            Logger::instance()->debug('User login failed: Incorrect password');

            return null;
        }

        return $user;
    }
}
