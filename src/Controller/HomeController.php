<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Login\LoginHandler;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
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
            ],
        );
    }

    /**
     * Login action.
     */
    #[Route('/login', name: 'home_login')]
    public function loginAction(Request $request): Response
    {
        $form = $this->createFormBuilder()
            ->add('username', TextType::class)
            ->add('password', PasswordType::class)
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $username = trim($form->get('username')->getData());
            $password = trim($form->get('password')->getData());

            $loginHandler = new LoginHandler();

            $user = $loginHandler->getUserByUsernameAndPassword($username, $password);
            if ($user !== null) {
                $loginCookie = $loginHandler->loginUser($user);

                $redirectUrl = $request->query->get('r')
                    ?? $this->generateUrl('home_index');

                $response = new RedirectResponse($redirectUrl);
                $response->headers->setCookie($loginCookie);

                return $response;
            }

            $form->get('password')->addError(
                new FormError('Felaktigt användarnamn eller lösenord'),
            );
        }

        return $this->render(
            'home/login.html.twig',
            [
                'static_files' => $this->staticFilesUrl,
                'title' => 'Logga in',
                'form' => $form->createView(),
            ],
        );
    }
}
