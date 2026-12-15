<?php

declare(strict_types=1);

namespace App\Controllers;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Homs controller.
 */
class HomeController extends AbstractController
{
    /**
     * Index action.
     */
    #[Route('/', name: 'home')]
    public function indexAction(): Response
    {
        return new Response('Hello world!');
    }
}
