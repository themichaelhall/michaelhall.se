<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Homs controller.
 */
class HomeController extends BaseController
{
    /**
     * Index action.
     */
    #[Route('/', name: 'home')]
    public function indexAction(): Response
    {
        return $this->render(
            'home/index.html.twig',
            [
                'StaticFiles' => $this->getStaticFilesUrl(),
            ]
        );
    }
}
