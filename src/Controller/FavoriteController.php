<?php

namespace App\Controller;

use App\Entity\Recipe;
use App\Entity\User;
use App\Repository\RecipeRepository;
use App\Service\FavoriteService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class FavoriteController extends AbstractController
{
    #[Route('/recipes/{id}/favorite', name: 'app_recipe_favorite', requirements: ['id' => '\d+'], methods: ['POST'])]
    #[IsGranted('ROLE_USER')]
    public function toggle(Request $request, Recipe $recipe, FavoriteService $favoriteService): Response
    {
        if (!$this->isCsrfTokenValid('favorite' . $recipe->getId(), (string) $request->request->get('_token'))) {
            $this->addFlash('danger', 'Jeton de sécurité invalide.');

            return $this->redirectToRoute('app_recipe_show', ['id' => $recipe->getId()]);
        }

        /** @var User $user */
        $user = $this->getUser();
        $added = $favoriteService->toggle($user, $recipe);
        $this->addFlash('success', $added ? 'Recette ajoutée à vos favoris.' : 'Recette retirée de vos favoris.');

        if ($request->request->get('from') === 'favorites') {
            return $this->redirectToRoute('app_favorites');
        }

        return $this->redirectToRoute('app_recipe_show', ['id' => $recipe->getId()]);
    }

    #[Route('/favorites', name: 'app_favorites', methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function index(RecipeRepository $recipeRepository): Response
    {
        /** @var User $user */
        $user = $this->getUser();

        return $this->render('favorite/index.html.twig', [
            'recipes' => $recipeRepository->findFavoritesOf($user),
        ]);
    }
}