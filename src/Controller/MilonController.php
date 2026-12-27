<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\Login\LoginRequired;
use App\Core\Login\Module;
use App\Module\Milon\Model\Milon;
use App\Module\Milon\ViewModel\MilonViewModel;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Constraints\Range;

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
    public function editAction(Request $request): Response
    {
        $models = Milon::loadAll();

        $formBuilder = $this->createFormBuilder();
        foreach ($models as $model) {
            $min = $model->currentWeight - 10;
            $max = $model->currentWeight + 10;

            $formBuilder->add(
                'm' . $model->id,
                IntegerType::class,
                [
                    'label' => $model->name,
                    'data' => $model->currentWeight,
                    'attr' => [
                        'min' => $min,
                        'max' => $max,
                        'step' => 1,
                    ],
                    'constraints' => [
                        new Range(
                            min: $min,
                            max: $max,
                            notInRangeMessage: 'Felaktigt värde',
                        ),
                    ],
                ],
            );
        }

        $form = $formBuilder->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            foreach ($models as $model) {
                $newCurrentWeight = $form->get('m' . $model->id)->getData();
                if ($newCurrentWeight !== $model->currentWeight) {
                    $model->currentWeight = $newCurrentWeight;
                    $model->lastChangeTimestamp = time();
                    $model->save();
                }
            }

            return new RedirectResponse(
                $this->generateUrl('milon_index'),
            );
        }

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
