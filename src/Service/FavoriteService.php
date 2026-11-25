<?php

namespace App\Service;

use App\Entity\Recipe;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

class FavoriteService
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    /** Ajoute ou retire la recette des favoris. Retourne true si elle a été ajoutée. */
    public function toggle(User $user, Recipe $recipe): bool
    {
        if ($user->hasFavorite($recipe)) {
            $user->removeFavorite($recipe);
            $added = false;
        } else {
            $user->addFavorite($recipe);
            $added = true;
        }

        $this->em->flush();

        return $added;
    }
}