<?php

declare(strict_types=1);

namespace App\Core\Login;

use Attribute;

/**
 * Attribute to use when login is required.
 */
#[Attribute]
class LoginRequired
{
    /**
     * @param Module $module
     */
    public function __construct(
        public private(set) readonly Module $module,
    ) {}
}
