<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Helpers\Logger;
use DataTypes\Net\Host;
use DataTypes\Net\Url;
use DataTypes\Net\UrlInterface;
use DataTypes\Net\UrlPath;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpKernel\Event\ControllerEvent;

/**
 * Base controller class.
 */
abstract class BaseController extends AbstractController
{
    /**
     * On pre action event.
     */
    public function onPreActionEvent(ControllerEvent $controllerEvent): void
    {
        $requestUrl = Url::parse($controllerEvent->getRequest()->getUri());

        Logger::instance()->info('New request for ' . $requestUrl);

        $this->staticFilesUrl = Url::fromParts(
            $requestUrl->getScheme(),
            Host::parse('cdn.' . $requestUrl->getHost()->getHostname()),
            null,
            UrlPath::parse('/')
        );
    }

    /**
     * Static files url.
     */
    protected private(set) UrlInterface $staticFilesUrl;
}
