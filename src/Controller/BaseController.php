<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Login\LoginHandler;
use App\Core\Login\LoginRequired;
use App\Core\Login\Model\User;
use App\Repository\Repository;
use DataTypes\Net\Host;
use DataTypes\Net\Url;
use DataTypes\Net\UrlInterface;
use DataTypes\Net\UrlPath;
use ReflectionAttribute;
use ReflectionClass;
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
        $requestUrl = Url::parse($request->getUri());

        $loginHandler = new LoginHandler();
        $this->loggedInUser = $loginHandler->getUserByLoginCookie($request);

        $reflectionController = new ReflectionClass($this);
        $reflectionAttributes = $reflectionController->getAttributes(
            LoginRequired::class,
            ReflectionAttribute::IS_INSTANCEOF,
        );

        foreach ($reflectionAttributes as $reflectionAttribute) {
            if (
                $this->loggedInUser === null
                || !in_array(
                    $reflectionAttribute->newInstance()->module,
                    $this->loggedInUser->allowedModules,
                    true,
                )
            ) {
                die('Failed'); // fixme: redirect to login page
            }
        }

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
