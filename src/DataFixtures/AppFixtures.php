<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Ingredient;
use App\Entity\Rating;
use App\Entity\Recipe;
use App\Entity\RecipeIngredient;
use App\Entity\User;
use App\Enum\Difficulty;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        mt_srand(42); // données reproductibles

        // ---------- Utilisateurs ----------
        $users = [];
        $usersData = [
            ['admin@recettes.test', 'admin', ['ROLE_ADMIN'], 'Admin1234'],
            ['marie@recettes.test', 'marie', [], 'User1234'],
            ['ahmed@recettes.test', 'ahmed', [], 'User1234'],
        ];
        foreach ($usersData as [$email, $username, $roles, $password]) {
            $user = (new User())
                ->setEmail($email)
                ->setUsername($username)
                ->setRoles($roles);
            $user->setPassword($this->hasher->hashPassword($user, $password));
            $manager->persist($user);
            $users[] = $user;
        }
        [$admin, $marie, $ahmed] = $users;

        // ---------- Catégories ----------
        $categories = [];
        foreach (['Entrée', 'Plat', 'Dessert', 'Boisson', 'Apéritif'] as $name) {
            $category = (new Category())->setName($name);
            $manager->persist($category);
            $categories[$name] = $category;
        }

        // ---------- Ingrédients ----------
        $ingredients = [];
        $ingredientNames = [
            'Tomate', 'Concombre', 'Oignon', 'Poivron', 'Huile d\'olive', 'Thon', 'Citron',
            'Carotte', 'Pomme de terre', 'Courgette', 'Poulet', 'Semoule', 'Pois chiches',
            'Feuille de brick', 'Oeuf', 'Persil', 'Crème fraîche', 'Fromage râpé', 'Pomme',
            'Farine', 'Beurre', 'Sucre', 'Lait', 'Chocolat noir', 'Menthe', 'Thé vert',
            'Sel', 'Poivre',
        ];
        foreach ($ingredientNames as $name) {
            $ingredient = (new Ingredient())->setName($name);
            $manager->persist($ingredient);
            $ingredients[$name] = $ingredient;
        }

        // ---------- Recettes ----------
        $recipesData = [
            [
                'title' => 'Salade tunisienne',
                'description' => 'Une salade fraîche de légumes coupés fin, parfaite en été.',
                'steps' => "Couper les légumes en petits dés.\nAjouter le thon émietté.\nAssaisonner avec l'huile d'olive et le jus de citron.\nServir frais.",
                'prep' => 15, 'cook' => 0, 'servings' => 4,
                'difficulty' => Difficulty::FACILE, 'category' => 'Entrée', 'author' => $marie,
                'items' => [['Tomate', 3, 'pièce'], ['Concombre', 1, 'pièce'], ['Oignon', 1, 'pièce'], ['Poivron', 1, 'pièce'], ['Huile d\'olive', 3, 'cuillère à soupe'], ['Thon', 100, 'g'], ['Citron', 1, 'pièce']],
            ],
            [
                'title' => 'Soupe de légumes',
                'description' => 'Une soupe réconfortante et légère, idéale pour les soirs d\'hiver.',
                'steps' => "Éplucher et couper les légumes.\nFaire revenir l'oignon dans l'huile.\nAjouter les légumes et couvrir d'eau.\nCuire 30 minutes puis mixer.",
                'prep' => 15, 'cook' => 30, 'servings' => 4,
                'difficulty' => Difficulty::FACILE, 'category' => 'Entrée', 'author' => $ahmed,
                'items' => [['Carotte', 3, 'pièce'], ['Pomme de terre', 2, 'pièce'], ['Courgette', 2, 'pièce'], ['Oignon', 1, 'pièce'], ['Huile d\'olive', 2, 'cuillère à soupe'], ['Sel', 1, 'pincée']],
            ],
            [
                'title' => 'Couscous au poulet',
                'description' => 'Le grand classique, avec une semoule légère et des légumes fondants.',
                'steps' => "Faire revenir le poulet et les oignons.\nAjouter les légumes et les pois chiches, couvrir d'eau.\nCuire 45 minutes.\nPréparer la semoule à la vapeur.\nServir le tout ensemble.",
                'prep' => 30, 'cook' => 60, 'servings' => 6,
                'difficulty' => Difficulty::MOYEN, 'category' => 'Plat', 'author' => $ahmed,
                'items' => [['Poulet', 800, 'g'], ['Semoule', 500, 'g'], ['Carotte', 3, 'pièce'], ['Courgette', 2, 'pièce'], ['Pois chiches', 150, 'g'], ['Oignon', 2, 'pièce'], ['Huile d\'olive', 3, 'cuillère à soupe']],
            ],
            [
                'title' => 'Brik à l\'oeuf',
                'description' => 'Une feuille croustillante autour d\'un oeuf coulant et de thon.',
                'steps' => "Déposer le thon et le persil sur la feuille de brick.\nCasser un oeuf au centre.\nPlier en triangle.\nFaire frire 1 à 2 minutes de chaque côté.",
                'prep' => 20, 'cook' => 10, 'servings' => 4,
                'difficulty' => Difficulty::MOYEN, 'category' => 'Entrée', 'author' => $marie,
                'items' => [['Feuille de brick', 4, 'pièce'], ['Oeuf', 4, 'pièce'], ['Thon', 100, 'g'], ['Persil', 1, 'cuillère à soupe'], ['Huile d\'olive', 200, 'ml']],
            ],
            [
                'title' => 'Gratin de pommes de terre',
                'description' => 'Un gratin crémeux et doré, simple à préparer.',
                'steps' => "Couper les pommes de terre en fines rondelles.\nBeurrer un plat et disposer les rondelles.\nVerser la crème, saler, poivrer.\nParsemer de fromage et cuire 45 minutes à 180 °C.",
                'prep' => 20, 'cook' => 45, 'servings' => 4,
                'difficulty' => Difficulty::FACILE, 'category' => 'Plat', 'author' => $admin,
                'items' => [['Pomme de terre', 1000, 'g'], ['Crème fraîche', 200, 'ml'], ['Fromage râpé', 100, 'g'], ['Beurre', 20, 'g'], ['Sel', 1, 'pincée'], ['Poivre', 1, 'pincée']],
            ],
            [
                'title' => 'Tarte aux pommes',
                'description' => 'Une pâte sablée et des pommes caramélisées.',
                'steps' => "Préparer la pâte avec la farine, le beurre, le sucre et l'oeuf.\nÉtaler et garnir un moule.\nDisposer les pommes en rosace.\nCuire 40 minutes à 180 °C.",
                'prep' => 30, 'cook' => 40, 'servings' => 6,
                'difficulty' => Difficulty::MOYEN, 'category' => 'Dessert', 'author' => $marie,
                'items' => [['Pomme', 5, 'pièce'], ['Farine', 250, 'g'], ['Beurre', 125, 'g'], ['Sucre', 80, 'g'], ['Oeuf', 1, 'pièce']],
            ],
            [
                'title' => 'Crêpes',
                'description' => 'La pâte à crêpes de base, moelleuse et sans grumeaux.',
                'steps' => "Mélanger la farine, les oeufs et le sucre.\nAjouter le lait petit à petit.\nIncorporer le beurre fondu.\nLaisser reposer 30 minutes puis cuire à la poêle.",
                'prep' => 10, 'cook' => 20, 'servings' => 4,
                'difficulty' => Difficulty::FACILE, 'category' => 'Dessert', 'author' => $ahmed,
                'items' => [['Farine', 250, 'g'], ['Oeuf', 3, 'pièce'], ['Lait', 500, 'ml'], ['Beurre', 30, 'g'], ['Sucre', 2, 'cuillère à soupe']],
            ],
            [
                'title' => 'Mousse au chocolat',
                'description' => 'Une mousse aérienne au chocolat noir.',
                'steps' => "Faire fondre le chocolat.\nSéparer les blancs des jaunes.\nIncorporer les jaunes au chocolat.\nMonter les blancs en neige avec le sucre et les incorporer délicatement.\nAu frais 4 heures.",
                'prep' => 25, 'cook' => 0, 'servings' => 4,
                'difficulty' => Difficulty::DIFFICILE, 'category' => 'Dessert', 'author' => $admin,
                'items' => [['Chocolat noir', 200, 'g'], ['Oeuf', 6, 'pièce'], ['Sucre', 40, 'g']],
            ],
            [
                'title' => 'Thé à la menthe',
                'description' => 'Le thé sucré traditionnel, servi bien chaud.',
                'steps' => "Rincer le thé vert à l'eau chaude.\nAjouter la menthe et le sucre.\nVerser l'eau chaude et laisser infuser 5 minutes.",
                'prep' => 5, 'cook' => 10, 'servings' => 4,
                'difficulty' => Difficulty::FACILE, 'category' => 'Boisson', 'author' => $ahmed,
                'items' => [['Thé vert', 2, 'cuillère à soupe'], ['Menthe', 1, 'pièce'], ['Sucre', 50, 'g']],
            ],
        ];

        $recipes = [];
        foreach ($recipesData as $data) {
            $recipe = (new Recipe())
                ->setTitle($data['title'])
                ->setDescription($data['description'])
                ->setSteps($data['steps'])
                ->setPreparationTime($data['prep'])
                ->setCookingTime($data['cook'])
                ->setServings($data['servings'])
                ->setDifficulty($data['difficulty'])
                ->setCategory($categories[$data['category']])
                ->setAuthor($data['author']);

            foreach ($data['items'] as [$name, $quantity, $unit]) {
                $line = (new RecipeIngredient())
                    ->setIngredient($ingredients[$name])
                    ->setQuantity($quantity)
                    ->setUnit($unit);
                $recipe->addRecipeIngredient($line); // persisté en cascade
            }

            $manager->persist($recipe);
            $recipes[] = $recipe;
        }

        // ---------- Notes (jamais sur sa propre recette) ----------
        $comments = [null, 'Délicieux !', 'Facile et rapide.', 'À refaire.', 'Un peu trop salé pour moi.'];
        foreach ($recipes as $recipe) {
            foreach ($users as $user) {
                if ($user === $recipe->getAuthor()) {
                    continue;
                }
                $rating = (new Rating())
                    ->setUser($user)
                    ->setRecipe($recipe)
                    ->setValue(mt_rand(3, 5))
                    ->setComment($comments[array_rand($comments)]);
                $manager->persist($rating);
            }
        }

        // ---------- Favoris ----------
        foreach ([2, 4] as $index) {
            $marie->addFavorite($recipes[$index]);
        }
        foreach ([0, 5] as $index) {
            $ahmed->addFavorite($recipes[$index]);
        }

        $manager->flush();
    }
}