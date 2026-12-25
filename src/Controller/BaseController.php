<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Helper\Logger;
use App\Core\Login\LoginHandler;
use App\Core\Login\Model\User;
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

        $request = $controllerEvent->getRequest();

        $loginHandler = new LoginHandler();
        $this->loggedInUser = $loginHandler->getUserByLoginCookie($request);

        $requestUrl = Url::parse($request->getUri());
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

    /**
     * The currently logged in user.
     */
    protected private(set) ?User $loggedInUser;
}
