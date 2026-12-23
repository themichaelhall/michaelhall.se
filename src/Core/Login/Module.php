<?php

declare(strict_types=1);

namespace App\Core\Login;

/**
 * Module enum.
 */
enum Module: string
{
    /**
     * Doorpad module.
     */
    case Doorpad = 'doorpad';

    /**
     * Account balance module.
     */
    case Balance = 'balance';

    /**
     * Milon module.
     */
    case Milon = 'milon';
}
