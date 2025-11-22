<?php

namespace App\Entity;

use App\Repository\CharacterRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=CharacterRepository::class)
 * @ORM\Table(name="`character`")
 */
class Character
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $name;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $nickname;

    /**
     * @ORM\Column(type="text")
     */
    private $description;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $image;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $gender;

    /**
     * @ORM\Column(type="integer", nullable=true)
     */
    private $age;

    /**
     * @ORM\Column(type="float")
     */
    private $rating;

    /**
     * @ORM\Column(type="integer")
     */
    private $ratingCounts;

/**
 * @ORM\ManyToMany(targetEntity=Anime::class, inversedBy="characters")
 * @ORM\JoinTable(name="anime_character",
 *      joinColumns={@ORM\JoinColumn(name="character_id", referencedColumnName="id")},
 *      inverseJoinColumns={@ORM\JoinColumn(name="anime_id",   referencedColumnName="id")}
 * )
 */
private $anime;

/**
 * @ORM\ManyToMany(targetEntity=User::class, mappedBy="favoriteCharacters")
 */
private $usersFavorites;

    public function __construct()
    {
        $this->anime = new ArrayCollection();
        $this->usersFavorites = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getNickname(): ?string
    {
        return $this->nickname;
    }

    public function setNickname(?string $nickname): self
    {
        $this->nickname = $nickname;

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): self
    {
        $this->description = $description;

        return $this;
    }

    public function getImage(): ?string
    {
        return $this->image;
    }

    public function setImage(string $image): self
    {
        $this->image = $image;

        return $this;
    }

    public function getGender(): ?string
    {
        return $this->gender;
    }

    public function setGender(string $gender): self
    {
        $this->gender = $gender;

        return $this;
    }

    public function getAge(): ?int
    {
        return $this->age;
    }

    public function setAge(?int $age): self
    {
        $this->age = $age;

        return $this;
    }

    public function getRating(): ?float
    {
        return $this->rating;
    }

    public function setRating(float $rating): self
    {
        $this->rating = $rating;

        return $this;
    }

    public function getRatingCounts(): ?int
    {
        return $this->ratingCounts;
    }

    public function setRatingCounts(int $ratingCounts): self
    {
        $this->ratingCounts = $ratingCounts;

        return $this;
    }

    /**
     * @return Collection<int, Anime>
     */
    public function getAnime(): Collection
    {
        return $this->anime;
    }

    public function addAnime(Anime $anime): self
    {
        if (!$this->anime->contains($anime)) {
            $this->anime[] = $anime;
        }

        return $this;
    }

    public function removeAnime(Anime $anime): self
    {
        $this->anime->removeElement($anime);

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getUsersFavorites(): Collection
    {
        return $this->usersFavorites;
    }

    public function addUsersFavorite(User $usersFavorite): self
    {
        if (!$this->usersFavorites->contains($usersFavorite)) {
            $this->usersFavorites[] = $usersFavorite;
            $usersFavorite->addFavoriteCharacter($this);
        }

        return $this;
    }

    public function removeUsersFavorite(User $usersFavorite): self
    {
        if ($this->usersFavorites->removeElement($usersFavorite)) {
            $usersFavorite->removeFavoriteCharacter($this);
        }

        return $this;
    }
}
