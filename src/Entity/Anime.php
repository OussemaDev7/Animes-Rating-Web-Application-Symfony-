<?php

namespace App\Entity;

use App\Repository\AnimeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\HttpFoundation\File\UploadedFile;

/**
 * @ORM\Entity(repositoryClass=AnimeRepository::class)
 */
class Anime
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
    private $title;

    /**
     * @ORM\Column(type="text")
     */
    private $description;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $poster;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $banner;

    /**
     * @Assert\Image(maxSize="2M")
     */
    private $posterFile;

    /**
     * @Assert\Image(maxSize="2M")
     */
    private $bannerFile;

    /**
     * @ORM\Column(type="datetime")
     */
    private $releaseDate;

    /**
     * @ORM\Column(type="datetime", nullable=true)
     */
    private $endDate;

    /**
     * @ORM\Column(type="integer")
     */
    private $episodes;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $status;

    /**
     * @ORM\Column(type="array")
     */
    private $genres = [];

    /**
     * @ORM\Column(type="float", options={"default": 0})
     */
    private $rating;

    /**
     * @ORM\Column(type="integer", options={"default": 0})
     */
    private $ratingCounts;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $studio;

    /**
     * @ORM\Column(type="integer")
     */
    private $seasonsNumber;

    /**
     * @ORM\ManyToOne(targetEntity=Anime::class, inversedBy="seasons")
     * @ORM\JoinColumn(name="parent_anime_id", referencedColumnName="id", onDelete="SET NULL")
     */
    private $parentAnime;

    /**
     * @ORM\OneToMany(targetEntity=Anime::class, mappedBy="parentAnime")
     */
    private $seasons;

    /**
     * @ORM\ManyToMany(targetEntity=Character::class, mappedBy="anime")
     */
    private $characters;

    /**
     * @ORM\ManyToMany(targetEntity=User::class, mappedBy="ratedAnimes")
     */
    private $raters;

    /**
     * @ORM\ManyToMany(targetEntity=User::class, mappedBy="favoriteAnimes")
     */
    private $favorites;

    /**
     * @ORM\ManyToMany(targetEntity=User::class, mappedBy="toBeWatchedAnimes")
     */
    private $watchLater;

    /**
     * @ORM\ManyToMany(targetEntity=User::class, mappedBy="finishedAnimes")
     */
    private $usersFinished;

    public function __construct()
    {
        $this->seasons = new ArrayCollection();
        $this->characters = new ArrayCollection();
        $this->raters = new ArrayCollection();
        $this->favorites = new ArrayCollection();
        $this->watchLater = new ArrayCollection();
        $this->usersFinished = new ArrayCollection();
        $this->genres = [];
        $this->rating = 0.0;
        $this->ratingCounts = 0;
        $this->studio = 'Unknown Studio';
        $this->seasonsNumber = 1;
        $this->poster = '/uploads/default_poster.jpg';
        $this->banner = '/uploads/default_banner.jpg';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;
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

    public function getPoster(): ?string
    {
        return $this->poster;
    }

    public function setPoster(string $poster): self
    {
        $this->poster = $poster;
        return $this;
    }

    public function getBanner(): ?string
    {
        return $this->banner;
    }

    public function setBanner(string $banner): self
    {
        $this->banner = $banner;
        return $this;
    }

    public function getPosterFile(): ?UploadedFile
    {
        return $this->posterFile;
    }

    public function setPosterFile(?UploadedFile $file): self
    {
        $this->posterFile = $file;
        return $this;
    }

    public function getBannerFile(): ?UploadedFile
    {
        return $this->bannerFile;
    }

    public function setBannerFile(?UploadedFile $file): self
    {
        $this->bannerFile = $file;
        return $this;
    }

    public function getReleaseDate(): ?\DateTimeInterface
    {
        return $this->releaseDate;
    }

    public function setReleaseDate(\DateTimeInterface $releaseDate): self
    {
        $this->releaseDate = $releaseDate;
        return $this;
    }

    public function getEndDate(): ?\DateTimeInterface
    {
        return $this->endDate;
    }

    public function setEndDate(?\DateTimeInterface $endDate): self
    {
        $this->endDate = $endDate;
        return $this;
    }

    public function getEpisodes(): ?int
    {
        return $this->episodes;
    }

    public function setEpisodes(int $episodes): self
    {
        $this->episodes = $episodes;
        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getGenres(): ?array
    {
        return $this->genres;
    }

    public function setGenres(array $genres): self
    {
        $this->genres = $genres;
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

    public function getStudio(): ?string
    {
        return $this->studio;
    }

    public function setStudio(string $studio): self
    {
        $this->studio = $studio;
        return $this;
    }

    public function getSeasonsNumber(): ?int
    {
        return $this->seasonsNumber;
    }

    public function setSeasonsNumber(int $seasonsNumber): self
    {
        $this->seasonsNumber = $seasonsNumber;
        return $this;
    }

    public function getParentAnime(): ?self
    {
        return $this->parentAnime;
    }

    public function setParentAnime(?self $parentAnime): self
    {
        $this->parentAnime = $parentAnime;
        return $this;
    }

    /**
     * @return Collection<int, self>
     */
    public function getSeasons(): Collection
    {
        return $this->seasons;
    }

    public function addSeason(self $season): self
    {
        if (!$this->seasons->contains($season)) {
            $this->seasons[] = $season;
            $season->setParentAnime($this);
        }
        return $this;
    }

    public function removeSeason(self $season): self
    {
        if ($this->seasons->removeElement($season)) {
            if ($season->getParentAnime() === $this) {
                $season->setParentAnime(null);
            }
        }
        return $this;
    }

    /**
     * @return Collection<int, Character>
     */
    public function getCharacters(): Collection
    {
        return $this->characters;
    }

    public function addCharacter(Character $character): self
    {
        if (!$this->characters->contains($character)) {
            $this->characters[] = $character;
            $character->addAnime($this);
        }
        return $this;
    }

    public function removeCharacter(Character $character): self
    {
        if ($this->characters->removeElement($character)) {
            $character->removeAnime($this);
        }
        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getRaters(): Collection
    {
        return $this->raters;
    }

    public function addRater(User $rater): self
    {
        if (!$this->raters->contains($rater)) {
            $this->raters[] = $rater;
            $rater->addRatedAnime($this);
        }
        return $this;
    }

    public function removeRater(User $rater): self
    {
        if ($this->raters->removeElement($rater)) {
            $rater->removeRatedAnime($this);
        }
        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getFavorites(): Collection
    {
        return $this->favorites;
    }

    public function addFavorite(User $favorite): self
    {
        if (!$this->favorites->contains($favorite)) {
            $this->favorites[] = $favorite;
            $favorite->addFavoriteAnime($this);
        }
        return $this;
    }

    public function removeFavorite(User $favorite): self
    {
        if ($this->favorites->removeElement($favorite)) {
            $favorite->removeFavoriteAnime($this);
        }
        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getWatchLater(): Collection
    {
        return $this->watchLater;
    }

    public function addWatchLater(User $watchLater): self
    {
        if (!$this->watchLater->contains($watchLater)) {
            $this->watchLater[] = $watchLater;
            $watchLater->addToBeWatchedAnime($this);
        }
        return $this;
    }

    public function removeWatchLater(User $watchLater): self
    {
        if ($this->watchLater->removeElement($watchLater)) {
            $watchLater->removeToBeWatchedAnime($this);
        }
        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getUsersFinished(): Collection
    {
        return $this->usersFinished;
    }

    public function addUsersFinished(User $usersFinished): self
    {
        if (!$this->usersFinished->contains($usersFinished)) {
            $this->usersFinished[] = $usersFinished;
            $usersFinished->addFinishedAnime($this);
        }
        return $this;
    }

    public function removeUsersFinished(User $usersFinished): self
    {
        if ($this->usersFinished->removeElement($usersFinished)) {
            $usersFinished->removeFinishedAnime($this);
        }
        return $this;
    }
}