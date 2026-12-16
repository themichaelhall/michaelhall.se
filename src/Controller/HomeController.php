<?php

declare(strict_types=1);

namespace App\Controller;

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
        return $this->render('home/index.html.twig');
    }
}
