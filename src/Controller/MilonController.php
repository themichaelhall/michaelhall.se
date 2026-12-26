<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Login\LoginRequired;
use App\Core\Login\Module;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Milon controller class.
 */
#[LoginRequired(Module::Milon)]
class MilonController extends BaseController
{
    /**
     * Index action.
     */
    #[Route('/milon/', name: 'milon_index')]
    public function indexAction(): Response
    {
        return $this->render(
            'milon/index.html.twig',
            [
                'title' => 'Milon',
                'static_files' => $this->staticFilesUrl,
            ],
        );
    }
}
