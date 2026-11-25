<?php

namespace App\Controller;

use App\Entity\Recipe;
use App\Entity\User;
use App\Form\RatingType;
use App\Service\RatingService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class RatingController extends AbstractController
{
    #[Route('/recipes/{id}/rate', name: 'app_recipe_rate', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function rate(Request $request, Recipe $recipe, RatingService $ratingService): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        if (!$ratingService->canRate($user, $recipe)) {
            $this->addFlash('danger', 'Vous ne pouvez pas noter votre propre recette.');

            return $this->redirectToRoute('app_recipe_show', ['id' => $recipe->getId()]);
        }

        $rating = $ratingService->getOrCreate($user, $recipe);
        $form = $this->createForm(RatingType::class, $rating);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $ratingService->save($rating);
            $this->addFlash('success', 'Votre note a été enregistrée.');
        } else {
            $this->addFlash('danger', 'Note invalide : choisissez une valeur de 1 à 5.');
        }

        return $this->redirectToRoute('app_recipe_show', ['id' => $recipe->getId()]);
    }
}