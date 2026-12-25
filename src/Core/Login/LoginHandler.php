<?php

declare(strict_types=1);

namespace App\Core\Login;

use App\Core\Helper\Logger;
use App\Core\Login\Model\User;
use App\Core\Login\Model\UserLogin;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Request;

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

    /**
     * Try to get a user by login cookie.
     */
    public function getUserByLoginCookie(Request $request): ?User
    {
        $loginCookieValue = $request->cookies->get(self::LOGIN_COOKIE_NAME);
        if ($loginCookieValue === null) {
            Logger::instance()->debug('No login cookie found');

            return null;
        }

        Logger::instance()->debug('Login cookie found');

        $userLogin = UserLogin::loadByCookieValue($loginCookieValue);
        if ($userLogin === null) {
            Logger::instance()->debug('Login cookie was not valid');

            return null;
        }

        $user = $userLogin->user;
        Logger::instance()->info('Logged in user is ' . $user);

        return $user;
    }

    /**
     * Log in a user.
     */
    public function loginUser(User $user): Cookie
    {
        Logger::instance()->info('Logging in user ' . $user);

        $cookieValue = bin2hex(random_bytes(32));

        $userLogin = UserLogin::build($user, $cookieValue);
        $userLogin->create();

        $responseCookie = Cookie::create(
            self::LOGIN_COOKIE_NAME,
            $cookieValue,
            (new \DateTimeImmutable())->add(new \DateInterval('P10Y')),
            '/',
            null,
            false,
            true,
            false,
            Cookie::SAMESITE_LAX,
        );

        return $responseCookie;
    }

    /**
     * @var string The login cookie name.
     */
    private const LOGIN_COOKIE_NAME = 'l';
}
