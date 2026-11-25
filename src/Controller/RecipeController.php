<?php

namespace App\Controller;

use App\Entity\Recipe;
use App\Entity\RecipeIngredient;
use App\Entity\User;
use App\Form\RatingType;
use App\Form\RecipeType;
use App\Repository\RecipeRepository;
use App\Security\RecipeVoter;
use App\Service\ImageUploader;
use App\Service\RatingService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/recipes')]
class RecipeController extends AbstractController
{
    #[Route('', name: 'app_recipe_index', methods: ['GET'])]
    public function index(RecipeRepository $recipeRepository): Response
    {
        return $this->render('recipe/index.html.twig', [
            'recipes' => $recipeRepository->findAllWithRelations(),
        ]);
    }

    #[Route('/new', name: 'app_recipe_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $em, ImageUploader $uploader): Response
    {
        $recipe = new Recipe();
        $recipe->addRecipeIngredient(new RecipeIngredient()); // une ligne vide au départ

        $form = $this->createForm(RecipeType::class, $recipe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form->get('imageFile')->getData();
            if ($file) {
                $recipe->setImage($uploader->upload($file));
            }

            $recipe->setAuthor($this->getUser());
            $em->persist($recipe);
            $em->flush();

            $this->addFlash('success', 'Recette publiée.');

            return $this->redirectToRoute('app_recipe_show', ['id' => $recipe->getId()]);
        }

        return $this->render('recipe/new.html.twig', ['form' => $form]);
    }

    #[Route('/{id}', name: 'app_recipe_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Recipe $recipe, RatingService $ratingService): Response
    {
        $ratingForm = null;
        $user = $this->getUser();

        // Le formulaire de note n'existe que pour un utilisateur connecté qui n'est pas l'auteur
        if ($user instanceof User && $ratingService->canRate($user, $recipe)) {
            $ratingForm = $this->createForm(
                RatingType::class,
                $ratingService->getOrCreate($user, $recipe),
                ['action' => $this->generateUrl('app_recipe_rate', ['id' => $recipe->getId()])]
            );
        }

        return $this->render('recipe/show.html.twig', [
            'recipe' => $recipe,
            'ratingForm' => $ratingForm,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_recipe_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Recipe $recipe, EntityManagerInterface $em, ImageUploader $uploader): Response
    {
        $this->denyAccessUnlessGranted(RecipeVoter::EDIT, $recipe);

        $form = $this->createForm(RecipeType::class, $recipe);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form->get('imageFile')->getData();
            if ($file) {
                $uploader->delete($recipe->getImage()); // supprime l'ancienne image
                $recipe->setImage($uploader->upload($file));
            }

            $em->flush();

            $this->addFlash('success', 'Recette modifiée.');

            return $this->redirectToRoute('app_recipe_show', ['id' => $recipe->getId()]);
        }

        return $this->render('recipe/edit.html.twig', [
            'recipe' => $recipe,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_recipe_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, Recipe $recipe, EntityManagerInterface $em, ImageUploader $uploader): Response
    {
        $this->denyAccessUnlessGranted(RecipeVoter::DELETE, $recipe);

        if ($this->isCsrfTokenValid('delete' . $recipe->getId(), (string) $request->request->get('_token'))) {
            $image = $recipe->getImage();

            $em->remove($recipe);
            $em->flush();

            $uploader->delete($image); // supprime le fichier une fois la recette supprimée
            $this->addFlash('success', 'Recette supprimée.');
        } else {
            $this->addFlash('danger', 'Jeton de sécurité invalide.');
        }

        return $this->redirectToRoute('app_recipe_index');
    }
}