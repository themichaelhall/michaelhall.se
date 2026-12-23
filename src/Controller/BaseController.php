<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\Repository;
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
        Repository::init(
            $_ENV['DATABASE_CONNECTION_STRING'],
            $_ENV['DATABASE_USER'],
            $_ENV['DATABASE_PASSWORD'],
        );

        $requestUrl = Url::parse($controllerEvent->getRequest()->getUri());

        $this->staticFilesUrl = Url::fromParts(
            $requestUrl->getScheme(),
            Host::parse('cdn.' . $requestUrl->getHost()->getHostname()),
            null,
            UrlPath::parse('/'),
        );
    }

    /**
     * Static files url.
     */
    protected private(set) UrlInterface $staticFilesUrl;
}
