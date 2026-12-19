<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Helpers\Logger;
use DataTypes\Net\Host;
use DataTypes\Net\Url;
use DataTypes\Net\UrlInterface;
use DataTypes\Net\UrlPath;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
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
        Logger::instance()->info('New request for ' . $controllerEvent->getRequest()->getUri());
    }

    /**
     * Returns the Url for the static files.
     */
    protected function getStaticFilesUrl(Request $request): UrlInterface
    {
        $requestUrl = Url::parse($request->getUri());

        return Url::fromParts(
            $requestUrl->getScheme(),
            Host::parse('cdn.' . $requestUrl->getHost()->getHostname()),
            null,
            UrlPath::parse('/')
        );
    }
}
