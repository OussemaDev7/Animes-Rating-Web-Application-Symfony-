<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity(repositoryClass=UserRepository::class)
 * @UniqueEntity(fields={"email"}, message="Cette adresse email est déjà utilisée.")
 * @UniqueEntity(fields={"username"}, message="Ce nom d'utilisateur est déjà pris.")
 */
class User implements UserInterface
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
    private $username;

    /**
     * @ORM\Column(type="string", length=255)
     */
    private $email;

    /**
     * @ORM\Column(type="string", length=255)
     * @Assert\Length(
     *      min=8,
     *      minMessage="Votre mot de passe doit comporter au minimum {{ limit }} caractères"
     * )
     */
    private $password;

    /**
     * @Assert\EqualTo(propertyPath="password", message="Vous n’avez pas saisi le même mot de passe.")
     */
    private $confirm_password;

    /**
     * @ORM\Column(type="string", length=50)
     */
    private $role = 'ROLE_USER';

    /**
     * @ORM\Column(type="datetime")
     */
    private $createdAt;

    /**
     * @ORM\Column(type="string", length=255, nullable=true)
     */
    private $avatar;

    /**
     * @ORM\Column(type="text")
     */
    private $bio;

    /**
     * @ORM\Column(type="array", nullable=true)
     */
    private $notifications = [];

    /**
     * @ORM\ManyToMany(targetEntity=Anime::class, inversedBy="raters")
     * @ORM\JoinTable(name="user_rated_animes")
     */
    private $ratedAnimes;

    /**
     * @ORM\ManyToMany(targetEntity=Anime::class, inversedBy="favorites")
     * @ORM\JoinTable(name="user_favorite_animes")
     */
    private $favoriteAnimes;

    /**
     * @ORM\ManyToMany(targetEntity=Anime::class, inversedBy="watchLater")
     * @ORM\JoinTable(name="user_to_be_watched_animes")
     */
    private $toBeWatchedAnimes;

    /**
     * @ORM\ManyToMany(targetEntity=Anime::class, inversedBy="usersFinished")
     * @ORM\JoinTable(name="user_finished_animes")
     */
    private $finishedAnimes;

    /**
     * @ORM\ManyToMany(targetEntity=Character::class, inversedBy="usersFavorites")
     * @ORM\JoinTable(name="user_favorite_characters")
     */
    private $favoriteCharacters;

    public function __construct()
    {
        $this->ratedAnimes = new ArrayCollection();
        $this->favoriteAnimes = new ArrayCollection();
        $this->toBeWatchedAnimes = new ArrayCollection();
        $this->finishedAnimes = new ArrayCollection();
        $this->favoriteCharacters = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(string $username): self
    {
        $this->username = $username;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): self
    {
        $this->password = $password;

        return $this;
    }

    public function getRoles(): array
    {
        // Return the role as an array to comply with UserInterface
        return [$this->role];
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(string $role): self
    {
        $this->role = $role;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getAvatar(): ?string
    {
        return $this->avatar;
    }

    public function setAvatar(?string $avatar): self
    {
        $this->avatar = $avatar;

        return $this;
    }

    public function getBio(): ?string
    {
        return $this->bio;
    }

    public function setBio(string $bio): self
    {
        $this->bio = $bio;

        return $this;
    }

    public function getNotifications(): ?array
    {
        return $this->notifications;
    }

    public function setNotifications(?array $notifications): self
    {
        $this->notifications = $notifications;

        return $this;
    }

    /**
     * @return Collection<int, Anime>
     */
    public function getRatedAnimes(): Collection
    {
        return $this->ratedAnimes;
    }

    public function addRatedAnime(Anime $ratedAnime): self
    {
        if (!$this->ratedAnimes->contains($ratedAnime)) {
            $this->ratedAnimes[] = $ratedAnime;
            $ratedAnime->addRater($this); // Ensure bidirectional relationship
        }

        return $this;
    }

    public function removeRatedAnime(Anime $ratedAnime): self
    {
        if ($this->ratedAnimes->removeElement($ratedAnime)) {
            $ratedAnime->removeRater($this); // Ensure bidirectional relationship
        }

        return $this;
    }

    /**
     * @return Collection<int, Anime>
     */
    public function getFavoriteAnimes(): Collection
    {
        return $this->favoriteAnimes;
    }

    public function addFavoriteAnime(Anime $favoriteAnime): self
    {
        if (!$this->favoriteAnimes->contains($favoriteAnime)) {
            $this->favoriteAnimes[] = $favoriteAnime;
            $favoriteAnime->addFavorite($this);
        }

        return $this;
    }

    public function removeFavoriteAnime(Anime $favoriteAnime): self
    {
        if ($this->favoriteAnimes->removeElement($favoriteAnime)) {
            $favoriteAnime->removeFavorite($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Anime>
     */
    public function getToBeWatchedAnimes(): Collection
    {
        return $this->toBeWatchedAnimes;
    }

    public function addToBeWatchedAnime(Anime $toBeWatchedAnime): self
    {
        if (!$this->toBeWatchedAnimes->contains($toBeWatchedAnime)) {
            $this->toBeWatchedAnimes[] = $toBeWatchedAnime;
            $toBeWatchedAnime->addWatchLater($this);
        }

        return $this;
    }

    public function removeToBeWatchedAnime(Anime $toBeWatchedAnime): self
    {
        if ($this->toBeWatchedAnimes->removeElement($toBeWatchedAnime)) {
            $toBeWatchedAnime->removeWatchLater($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Anime>
     */
    public function getFinishedAnimes(): Collection
    {
        return $this->finishedAnimes;
    }

    public function addFinishedAnime(Anime $finishedAnime): self
    {
        if (!$this->finishedAnimes->contains($finishedAnime)) {
            $this->finishedAnimes[] = $finishedAnime;
            $finishedAnime->addUsersFinished($this);
        }

        return $this;
    }

    public function removeFinishedAnime(Anime $finishedAnime): self
    {
        if ($this->finishedAnimes->removeElement($finishedAnime)) {
            $finishedAnime->removeUsersFinished($this);
        }

        return $this;
    }

    /**
     * @return Collection<int, Character>
     */
    public function getFavoriteCharacters(): Collection
    {
        return $this->favoriteCharacters;
    }

    public function addFavoriteCharacter(Character $favoriteCharacter): self
    {
        if (!$this->favoriteCharacters->contains($favoriteCharacter)) {
            $this->favoriteCharacters[] = $favoriteCharacter;
            // If Character has a bidirectional relationship, update the other side
        }

        return $this;
    }

    public function removeFavoriteCharacter(Character $favoriteCharacter): self
    {
        $this->favoriteCharacters->removeElement($favoriteCharacter);
        // If Character has a bidirectional relationship, update the other side

        return $this;
    }

    public function getConfirmPassword()
    {
        return $this->confirm_password;
    }

    public function setConfirmPassword($confirm_password)
    {
        $this->confirm_password = $confirm_password;
        return $this;
    }

    public function getSalt(): ?string
    {
        // bcrypt doesn’t need a salt other than what's built into the hash
        return null;
    }

    public function eraseCredentials(): void
    {
        // Clear temporary sensitive data
        $this->confirm_password = null;
    }

    // Add getUserIdentifier for Symfony 6+ compatibility
    public function getUserIdentifier(): string
    {
        return $this->email;
    }
}