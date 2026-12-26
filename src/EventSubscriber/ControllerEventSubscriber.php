<?php

declare(strict_types=1);

namespace App\EventSubscriber;

use App\Core\Helper\Logger;
use App\Controller\BaseController;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\ControllerEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Controller event subscriber.
 */
class ControllerEventSubscriber implements EventSubscriberInterface
{
    /**
     * Get subscribed events.
     */
    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::CONTROLLER => 'onPreActionEvent',
        ];
    }

    /**
     * On pre action event.
     */
    public function onPreActionEvent(ControllerEvent $controllerEvent): void
    {
        $controller = $controllerEvent->getController();

        Logger::instance()->info('New request for ' . $controllerEvent->getRequest()->getUri());

        if (is_array($controller) && $controller[0] instanceof BaseController) {
            $response = $controller[0]->onPreActionEvent($controllerEvent);

            if ($response !== null) {
                $controllerEvent->setController(
                    static fn() => $response,
                );
            }
        }
    }
}
