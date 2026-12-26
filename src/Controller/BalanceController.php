<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Login\LoginRequired;
use App\Core\Login\Module;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Balance controller class.
 */
#[LoginRequired(Module::Balance)]
class BalanceController extends BaseController
{
    /**
     * Index action.
     */
    #[Route('/balance/', name: 'balance_index')]
    public function indexAction(): Response
    {
        return $this->render(
            'balance/index.html.twig',
            [
                'title' => 'Kontobalans',
                'static_files' => $this->staticFilesUrl,
            ],
        );
    }
}
