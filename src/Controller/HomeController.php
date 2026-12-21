<?php

declare(strict_types=1);

namespace App\Controller;

use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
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
    #[Route('/', name: 'home_index')]
    public function indexAction(): Response
    {
        return $this->render(
            'home/index.html.twig',
            [
                'static_files' => $this->staticFilesUrl,
            ]
        );
    }

    /**
     * Login action.
     */
    #[Route('/login', name: 'home_login')]
    public function loginAction(): Response
    {
        $form = $this->createFormBuilder()
            ->add('username', TextType::class)
            ->add('password', PasswordType::class)
            ->getForm();

        return $this->render(
            'home/login.html.twig',
            [
                'static_files' => $this->staticFilesUrl,
                'title' => 'Logga in',
                'form' => $form->createView(),
            ]
        );
    }
}
