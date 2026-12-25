<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Balance controller class.
 */
class BalanceController extends BaseController
{
    /**
     * Index action.
     */
    #[Route('/balance/', name: 'balance_index')]
    public function indexAction(): Response
    {
        return new Response("Balance index page");
    }
}
