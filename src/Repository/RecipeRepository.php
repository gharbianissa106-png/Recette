<?php

namespace App\Repository;

use App\Entity\Recipe;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Recipe>
 */
class RecipeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Recipe::class);
    }

    /** @return Recipe[] */
    public function findAllWithRelations(): array
    {
        return $this->createQueryBuilder('r')
            ->addSelect('c', 'a', 'ra')
            ->join('r.category', 'c')
            ->join('r.author', 'a')
            ->leftJoin('r.ratings', 'ra')
            ->orderBy('r.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /** @return Recipe[] */
    public function findFavoritesOf(User $user): array
    {
        return $this->createQueryBuilder('r')
            ->addSelect('c', 'a', 'ra')
            ->join('r.category', 'c')
            ->join('r.author', 'a')
            ->join('r.favoritedBy', 'f')
            ->leftJoin('r.ratings', 'ra')
            ->where('f = :user')
            ->setParameter('user', $user)
            ->orderBy('r.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}