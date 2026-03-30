<?php

namespace App\Entity;

use App\Repository\ApplicationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ApplicationRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ORM\UniqueConstraint(name: 'unique_application', columns: ['candidate_id', 'job_offer_id'])]
class Application
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['application:read'])]
    private ?int $id = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(max: 2000)]
    #[Groups(['application:read', 'application:write'])]
    private ?string $coverLetter = null;

    #[ORM\Column(length: 20)]
    #[Groups(['application:read'])]
    private string $status = 'pending'; // pending | reviewed | accepted | rejected

    /**
     * Score computed by MatchingService (0–100).
     * Set automatically when the application is created.
     */
    #[ORM\Column(nullable: true)]
    #[Groups(['application:read'])]
    private ?int $matchingScore = null;

    #[ORM\Column]
    #[Groups(['application:read'])]
    private \DateTimeImmutable $appliedAt;

    #[ORM\Column(nullable: true)]
    #[Groups(['application:read'])]
    private ?\DateTimeImmutable $reviewedAt = null;

    // Many applications → one candidate
    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'applications')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['application:read'])]
    private ?User $candidate = null;

    // Many applications → one job offer
    #[ORM\ManyToOne(targetEntity: JobOffer::class, inversedBy: 'applications')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['application:read'])]
    private ?JobOffer $jobOffer = null;

    public function __construct()
    {
        $this->appliedAt = new \DateTimeImmutable();
    }

    #[ORM\PreUpdate]
    public function onPreUpdate(): void
    {
        if (in_array($this->status, ['reviewed', 'accepted', 'rejected'])) {
            $this->reviewedAt = new \DateTimeImmutable();
        }
    }

    // --- Getters / Setters ---

    public function getId(): ?int { return $this->id; }

    public function getCoverLetter(): ?string { return $this->coverLetter; }
    public function setCoverLetter(?string $coverLetter): static { $this->coverLetter = $coverLetter; return $this; }

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): static { $this->status = $status; return $this; }

    public function getMatchingScore(): ?int { return $this->matchingScore; }
    public function setMatchingScore(?int $matchingScore): static { $this->matchingScore = $matchingScore; return $this; }

    public function getAppliedAt(): \DateTimeImmutable { return $this->appliedAt; }
    public function getReviewedAt(): ?\DateTimeImmutable { return $this->reviewedAt; }

    public function getCandidate(): ?User { return $this->candidate; }
    public function setCandidate(?User $candidate): static { $this->candidate = $candidate; return $this; }

    public function getJobOffer(): ?JobOffer { return $this->jobOffer; }
    public function setJobOffer(?JobOffer $jobOffer): static { $this->jobOffer = $jobOffer; return $this; }
}
