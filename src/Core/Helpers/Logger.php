<?php

declare(strict_types=1);

namespace App\Core\Helpers;

use Monolog\Handler\FilterHandler;
use Monolog\Handler\FingersCrossedHandler;
use Monolog\Handler\NativeMailerHandler;
use Monolog\Handler\StreamHandler;

/**
 * Logger class.
 */
class Logger
{
    /**
     * @return \Monolog\Logger The logger.
     */
    public static function instance(): \Monolog\Logger
    {
        if (self::$instance === null) {
            $logFile = $_ENV['LOG_FILE'];
            $isDev = $_ENV['APP_ENV'] == 'dev';

            self::$instance = new \Monolog\Logger('michaelhall');

            // File logger.
            self::$instance->pushHandler(new StreamHandler($logFile . '.log', $isDev ? \Monolog\Logger::DEBUG : \Monolog\Logger::INFO));

            // Error logger.
            self::$instance->pushHandler(
                new FingersCrossedHandler(
                    new StreamHandler($logFile . '.ERROR.log', \Monolog\Logger::DEBUG),
                    \Monolog\Logger::WARNING
                )
            );

            // Native mail logger.
            self::$instance->pushHandler(
                new FilterHandler(
                    new NativeMailerHandler('hall@michaelhall.se', 'michaelhall notice', 'info@michaelhall.se', \Monolog\Logger::NOTICE),
                    \Monolog\Logger::NOTICE,
                    \Monolog\Logger::NOTICE
                )
            );
        }

        return self::$instance;
    }

    /**
     * @var \Monolog\Logger|null My logger.
     */
    private static \Monolog\Logger|null $instance = null;
}
