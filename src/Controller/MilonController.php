<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Login\LoginRequired;
use App\Core\Login\Module;
use App\Module\Milon\Model\Milon;
use App\Module\Milon\ViewModel\MilonViewModel;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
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
        $models = MilonViewModel::fromModels(
            Milon::loadAll(),
        );

        usort(
            $models,
            fn(MilonViewModel $m1, MilonViewModel $m2) => $m1->currentWeightPercentage <=> $m2->currentWeightPercentage,
        );

        return $this->render(
            'milon/index.html.twig',
            [
                'title' => 'Milon',
                'static_files' => $this->staticFilesUrl,
                'milons' => $models,
            ],
        );
    }

    /**
     * Edit action.
     */
    #[Route('/milon/edit', name: 'milon_edit')]
    public function editAction(): Response
    {
        $models = Milon::loadAll();

        $formBuilder = $this->createFormBuilder();
        foreach ($models as $model) {
            $formBuilder->add(
                'm' . $model->id,
                IntegerType::class,
                [
                    'label' => $model->name,
                    // fixme
                ],
            );
        }

        $form = $formBuilder->getForm();

        return $this->render(
            'milon/edit.html.twig',
            [
                'title' => 'Milon',
                'static_files' => $this->staticFilesUrl,
                'form' => $form->createView(),
            ],
        );
    }
}
