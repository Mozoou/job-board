<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\HasLifecycleCallbacks]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['user:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Email]
    #[Groups(['user:read', 'user:write'])]
    private ?string $email = null;

    #[ORM\Column]
    private array $roles = [];

    #[ORM\Column]
    private ?string $password = null;

    #[Assert\NotBlank(groups: ['user:create'])]
    #[Assert\Length(min: 8, groups: ['user:create'])]
    #[Groups(['user:write'])]
    private ?string $plainPassword = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    #[Groups(['user:read', 'user:write', 'job:read', 'application:read'])]
    private ?string $firstName = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    #[Groups(['user:read', 'user:write', 'job:read', 'application:read'])]
    private ?string $lastName = null;

    // ROLE_RECRUITER posts jobs, ROLE_CANDIDATE applies
    #[ORM\Column(length: 20)]
    #[Assert\Choice(choices: ['ROLE_RECRUITER', 'ROLE_CANDIDATE'])]
    #[Groups(['user:read', 'user:write'])]
    private string $role = 'ROLE_CANDIDATE';

    #[ORM\Column]
    #[Groups(['user:read'])]
    private \DateTimeImmutable $createdAt;

    // A recruiter has many job offers
    #[ORM\OneToMany(targetEntity: JobOffer::class, mappedBy: 'recruiter', cascade: ['persist', 'remove'])]
    private Collection $jobOffers;

    // A candidate has many applications
    #[ORM\OneToMany(targetEntity: Application::class, mappedBy: 'candidate', cascade: ['persist', 'remove'])]
    private Collection $applications;

    public function __construct()
    {
        $this->jobOffers    = new ArrayCollection();
        $this->applications = new ArrayCollection();
        $this->createdAt    = new \DateTimeImmutable();
    }

    // --- UserInterface ---

    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    public function getRoles(): array
    {
        $roles   = $this->roles;
        $roles[] = 'ROLE_USER';
        $roles[] = $this->role;
        return array_unique($roles);
    }

    public function eraseCredentials(): void
    {
        $this->plainPassword = null;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    // --- Getters / Setters ---

    public function getId(): ?int { return $this->id; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $email): static { $this->email = $email; return $this; }

    public function setPassword(string $password): static { $this->password = $password; return $this; }
    public function setRoles(array $roles): static { $this->roles = $roles; return $this; }

    public function getPlainPassword(): ?string { return $this->plainPassword; }
    public function setPlainPassword(?string $plainPassword): static { $this->plainPassword = $plainPassword; return $this; }

    public function getFirstName(): ?string { return $this->firstName; }
    public function setFirstName(string $firstName): static { $this->firstName = $firstName; return $this; }

    public function getLastName(): ?string { return $this->lastName; }
    public function setLastName(string $lastName): static { $this->lastName = $lastName; return $this; }

    public function getRole(): string { return $this->role; }
    public function setRole(string $role): static { $this->role = $role; return $this; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }

    public function getJobOffers(): Collection { return $this->jobOffers; }
    public function getApplications(): Collection { return $this->applications; }

    public function getFullName(): string
    {
        return trim("{$this->firstName} {$this->lastName}");
    }
}
