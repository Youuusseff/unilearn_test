<?php

namespace App\Entity;

use App\Repository\CombatSubmissionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CombatSubmissionRepository::class)]
class CombatSubmission
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'submissions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?CombatParticipant $participant = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $code = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $fileName = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $submittedAt = null;

    #[ORM\Column(nullable: true)]
    private ?float $qualityScore = null; // AI-generated quality score

    #[ORM\Column(nullable: true)]
    private ?float $optimizationScore = null; // AI-generated optimization score

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $feedback = null; // Detailed AI feedback

    #[ORM\Column]
    private ?bool $isLatest = true; // Track if this is the latest submission

    public function __construct()
    {
        $this->submittedAt = new \DateTime();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getParticipant(): ?CombatParticipant
    {
        return $this->participant;
    }

    public function setParticipant(?CombatParticipant $participant): static
    {
        $this->participant = $participant;
        return $this;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;
        return $this;
    }

    public function getFileName(): ?string
    {
        return $this->fileName;
    }

    public function setFileName(?string $fileName): static
    {
        $this->fileName = $fileName;
        return $this;
    }

    public function getSubmittedAt(): ?\DateTimeInterface
    {
        return $this->submittedAt;
    }

    public function setSubmittedAt(\DateTimeInterface $submittedAt): static
    {
        $this->submittedAt = $submittedAt;
        return $this;
    }

    public function getQualityScore(): ?float
    {
        return $this->qualityScore;
    }

    public function setQualityScore(?float $qualityScore): static
    {
        $this->qualityScore = $qualityScore;
        return $this;
    }

    public function getOptimizationScore(): ?float
    {
        return $this->optimizationScore;
    }

    public function setOptimizationScore(?float $optimizationScore): static
    {
        $this->optimizationScore = $optimizationScore;
        return $this;
    }

    public function getFeedback(): ?string
    {
        return $this->feedback;
    }

    public function setFeedback(?string $feedback): static
    {
        $this->feedback = $feedback;
        return $this;
    }

    public function isLatest(): ?bool
    {
        return $this->isLatest;
    }

    public function setIsLatest(bool $isLatest): static
    {
        $this->isLatest = $isLatest;
        return $this;
    }
}