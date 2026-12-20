<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use App\Core\Helpers\Logger;
use MichaelHall\CoreDump\CoreDump;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ExceptionEvent;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Exception subscriber class.
 */
class ExceptionSubscriber implements EventSubscriberInterface
{
    /**
     * Get subscribed events.
     */
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::EXCEPTION => 'onKernelException',
        ];
    }

    /**
     * On kernel exception.
     */
    public function onKernelException(ExceptionEvent $event): void
    {
        $exception = $event->getThrowable();
        if ($exception instanceof HttpExceptionInterface) {
            return;
        }

        $coreDump = new CoreDump($exception);
        Logger::instance()->error('Dumping core ' . $coreDump->save(dirname($_ENV['LOG_FILE'])));
    }
}
