<?php

namespace App\Entity;

use App\Enum\Difficulty;
use App\Repository\RecipeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: RecipeRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Recipe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 120)]
    #[Assert\NotBlank(message: 'Le titre est obligatoire.')]
    #[Assert\Length(min: 3, max: 120)]
    private ?string $title = null;

    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank]
    private ?string $description = null;

    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank]
    private ?string $steps = null;

    #[ORM\Column]
    #[Assert\PositiveOrZero]
    private int $preparationTime = 0;

    #[ORM\Column]
    #[Assert\PositiveOrZero]
    private int $cookingTime = 0;

    #[ORM\Column]
    #[Assert\Positive]
    private int $servings = 1;

    #[ORM\Column(enumType: Difficulty::class)]
    private Difficulty $difficulty = Difficulty::FACILE;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\ManyToOne(inversedBy: 'recipes')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $author = null;

    #[ORM\ManyToOne(inversedBy: 'recipes')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Choisissez une catégorie.')]
    private ?Category $category = null;

    /** @var Collection<int, RecipeIngredient> */
    #[ORM\OneToMany(targetEntity: RecipeIngredient::class, mappedBy: 'recipe', cascade: ['persist'], orphanRemoval: true)]
    #[Assert\Count(min: 1, minMessage: 'Ajoutez au moins un ingrédient.')]
    #[Assert\Valid]
    private Collection $recipeIngredients;

    /** @var Collection<int, Rating> */
    #[ORM\OneToMany(targetEntity: Rating::class, mappedBy: 'recipe', orphanRemoval: true)]
    private Collection $ratings;

    /** @var Collection<int, User> */
    #[ORM\ManyToMany(targetEntity: User::class, mappedBy: 'favorites')]
    private Collection $favoritedBy;

    public function __construct()
    {
        $this->recipeIngredients = new ArrayCollection();
        $this->ratings = new ArrayCollection();
        $this->favoritedBy = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    #[ORM\PreUpdate]
    public function touchUpdatedAt(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }

    public function getTitle(): ?string { return $this->title; }
    public function setTitle(string $title): static { $this->title = $title; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(string $description): static { $this->description = $description; return $this; }

    public function getSteps(): ?string { return $this->steps; }
    public function setSteps(string $steps): static { $this->steps = $steps; return $this; }

    public function getPreparationTime(): int { return $this->preparationTime; }
    public function setPreparationTime(int $preparationTime): static { $this->preparationTime = $preparationTime; return $this; }

    public function getCookingTime(): int { return $this->cookingTime; }
    public function setCookingTime(int $cookingTime): static { $this->cookingTime = $cookingTime; return $this; }

    public function getServings(): int { return $this->servings; }
    public function setServings(int $servings): static { $this->servings = $servings; return $this; }

    public function getDifficulty(): Difficulty { return $this->difficulty; }
    public function setDifficulty(Difficulty $difficulty): static { $this->difficulty = $difficulty; return $this; }

    public function getImage(): ?string { return $this->image; }
    public function setImage(?string $image): static { $this->image = $image; return $this; }

    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): ?\DateTimeImmutable { return $this->updatedAt; }

    public function getAuthor(): ?User { return $this->author; }
    public function setAuthor(?User $author): static { $this->author = $author; return $this; }

    public function getCategory(): ?Category { return $this->category; }
    public function setCategory(?Category $category): static { $this->category = $category; return $this; }

    /** @return Collection<int, RecipeIngredient> */
    public function getRecipeIngredients(): Collection { return $this->recipeIngredients; }

    public function addRecipeIngredient(RecipeIngredient $recipeIngredient): static
    {
        if (!$this->recipeIngredients->contains($recipeIngredient)) {
            $this->recipeIngredients->add($recipeIngredient);
            $recipeIngredient->setRecipe($this);
        }
        return $this;
    }

    public function removeRecipeIngredient(RecipeIngredient $recipeIngredient): static
    {
        // orphanRemoval supprime la ligne en base
        $this->recipeIngredients->removeElement($recipeIngredient);
        return $this;
    }

    /** @return Collection<int, Rating> */
    public function getRatings(): Collection { return $this->ratings; }

    /** @return Collection<int, User> */
    public function getFavoritedBy(): Collection { return $this->favoritedBy; }
    
    #[Assert\Callback]
public function validateUniqueIngredients(ExecutionContextInterface $context): void
{
    $seen = [];
    foreach ($this->recipeIngredients as $line) {
        $id = $line->getIngredient()?->getId();
        if ($id === null) {
            continue;
        }
        if (isset($seen[$id])) {
            $context->buildViolation('Un ingrédient ne peut apparaître qu\'une seule fois.')
                ->atPath('recipeIngredients')
                ->addViolation();
            return;
        }
        $seen[$id] = true;
    }
}
    /** Note moyenne (null s'il n'y a aucune note). */
    public function getAverageRating(): ?float
    {
        if ($this->ratings->isEmpty()) {
            return null;
        }
        $sum = 0;
        foreach ($this->ratings as $rating) {
            $sum += $rating->getValue();
        }
        return round($sum / $this->ratings->count(), 1);
    }
}