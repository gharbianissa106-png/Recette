<?php

namespace App\Service;

use App\Entity\Rating;
use App\Entity\Recipe;
use App\Entity\User;
use App\Repository\RatingRepository;
use Doctrine\ORM\EntityManagerInterface;

class RatingService
{
    public function __construct(
        private RatingRepository $ratings,
        private EntityManagerInterface $em,
    ) {
    }

    /** Un utilisateur ne peut pas noter sa propre recette. */
    public function canRate(User $user, Recipe $recipe): bool
    {
        return $recipe->getAuthor()?->getId() !== $user->getId();
    }

    /** Retourne la note existante de l'utilisateur, ou une nouvelle note vide. */
    public function getOrCreate(User $user, Recipe $recipe): Rating
    {
        if (!$this->canRate($user, $recipe)) {
            throw new \LogicException('Un utilisateur ne peut pas noter sa propre recette.');
        }

        return $this->ratings->findOneBy(['user' => $user, 'recipe' => $recipe])
            ?? (new Rating())->setUser($user)->setRecipe($recipe);
    }

    public function save(Rating $rating): void
    {
        $this->em->persist($rating);
        $this->em->flush();
    }
}