<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Daily quote controller.
 */
class DailyQuoteController extends AbstractController
{
    /**
     * Index action.
     */
    #[Route('/dailyquote/json', name: 'dailyquote_json')]
    public function jsonAction(): Response
    {
        return new JsonResponse([
            'date'   => date("Y-m-d"),
            'text'   => 'This is a test quote.',
            'author' => 'Quote McQuoteface',
        ]);
    }
}
