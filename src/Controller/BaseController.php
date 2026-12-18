<?php

declare(strict_types=1);

namespace App\Controller;

use DataTypes\Net\Host;
use DataTypes\Net\Url;
use DataTypes\Net\UrlInterface;
use DataTypes\Net\UrlPath;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;

/**
 * Base controller class.
 */
abstract class BaseController extends AbstractController
{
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
