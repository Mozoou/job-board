<?php

namespace App\Entity;

use App\Repository\JobOfferRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: JobOfferRepository::class)]
#[ORM\HasLifecycleCallbacks]
class JobOffer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['job:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 200)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 5, max: 200)]
    #[Groups(['job:read', 'job:write', 'application:read'])]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    #[Groups(['job:read', 'job:write'])]
    private ?string $description = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank]
    #[Groups(['job:read', 'job:write'])]
    private ?string $location = null;

    #[ORM\Column(length: 20)]
    #[Assert\Choice(choices: ['full-time', 'part-time', 'freelance', 'internship'])]
    #[Groups(['job:read', 'job:write'])]
    private string $contractType = 'full-time';

    #[ORM\Column(nullable: true)]
    #[Assert\PositiveOrZero]
    #[Groups(['job:read', 'job:write'])]
    private ?int $salaryMin = null;

    #[ORM\Column(nullable: true)]
    #[Assert\PositiveOrZero]
    #[Groups(['job:read', 'job:write'])]
    private ?int $salaryMax = null;

    /**
     * Required skills for matching — e.g. ['php', 'symfony', 'docker']
     * This is what the MatchingService uses.
     */
    #[ORM\Column(type: Types::JSON)]
    #[Groups(['job:read', 'job:write'])]
    private array $requiredSkills = [];

    #[ORM\Column(length: 20)]
    #[Groups(['job:read'])]
    private string $status = 'open'; // open | closed | draft

    #[ORM\Column]
    #[Groups(['job:read'])]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    #[Groups(['job:read'])]
    private ?\DateTimeImmutable $updatedAt = null;

    // Many job offers belong to one recruiter
    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'jobOffers')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['job:read'])]
    private ?User $recruiter = null;

    // One job offer has many applications
    #[ORM\OneToMany(targetEntity: Application::class, mappedBy: 'jobOffer', cascade: ['remove'])]
    private Collection $applications;

    public function __construct()
    {
        $this->applications = new ArrayCollection();
        $this->createdAt    = new \DateTimeImmutable();
    }

    #[ORM\PreUpdate]
    public function onPreUpdate(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    // --- Getters / Setters ---

    public function getId(): ?int { return $this->id; }

    public function getTitle(): ?string { return $this->title; }
    public function setTitle(string $title): static { $this->title = $title; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(string $description): static { $this->description = $description; return $this; }

    public function getLocation(): ?string { return $this->location; }
    public function setLocation(string $location): static { $this->location = $location; return $this; }

    public function getContractType(): string { return $this->contractType; }
    public function setContractType(string $contractType): static { $this->contractType = $contractType; return $this; }

    public function getSalaryMin(): ?int { return $this->salaryMin; }
    public function setSalaryMin(?int $salaryMin): static { $this->salaryMin = $salaryMin; return $this; }

    public function getSalaryMax(): ?int { return $this->salaryMax; }
    public function setSalaryMax(?int $salaryMax): static { $this->salaryMax = $salaryMax; return $this; }

    public function getRequiredSkills(): array { return $this->requiredSkills; }
    public function setRequiredSkills(array $requiredSkills): static { $this->requiredSkills = $requiredSkills; return $this; }

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): static { $this->status = $status; return $this; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): ?\DateTimeImmutable { return $this->updatedAt; }

    public function getRecruiter(): ?User { return $this->recruiter; }
    public function setRecruiter(?User $recruiter): static { $this->recruiter = $recruiter; return $this; }

    public function getApplications(): Collection { return $this->applications; }
}
