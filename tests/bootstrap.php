<?php

declare(strict_types=1);

require_once(dirname(__DIR__) . '/vendor/autoload.php');

use App\Repository\Repository;
use Symfony\Component\Dotenv\Dotenv;

new Dotenv()->bootEnv(dirname(__DIR__) . '/.env');

Repository::init(
    $_ENV['DATABASE_CONNECTION_STRING'],
    $_ENV['DATABASE_USER'],
    $_ENV['DATABASE_PASSWORD'],
);
