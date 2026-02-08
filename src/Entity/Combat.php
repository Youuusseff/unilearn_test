<?php

namespace App\Entity;

use App\Repository\CombatRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CombatRepository::class)]
class Combat
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $title = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $description = null;

    #[ORM\Column(length: 100)]
    private ?string $language = null; // C++, Java, Python, etc.

    #[ORM\Column(type: Types::TEXT)]
    private ?string $projectSubject = null;

    #[ORM\Column(length: 50)]
    private ?string $status = null; // pending, in_progress, completed, cancelled

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $startDate = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
    private ?\DateTimeInterface $endDate = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?int $winnerId = null; // Will store the winning user's ID

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $winnerRemarks = null; // AI/Prof remarks about the winner

    /**
     * @var Collection<int, CombatParticipant>
     */
    #[ORM\OneToMany(targetEntity: CombatParticipant::class, mappedBy: 'combat', orphanRemoval: true)]
    private Collection $participants;

    #[ORM\Column(nullable: true)]
    private ?int $maxParticipants = 2; // Default to 2 for duels

    #[ORM\Column(type: Types::INTEGER, nullable: true)]
    private ?int $durationHours = null; // Duration in hours

    public function __construct()
    {
        $this->participants = new ArrayCollection();
        $this->createdAt = new \DateTime();
        $this->status = 'pending';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getLanguage(): ?string
    {
        return $this->language;
    }

    public function setLanguage(string $language): static
    {
        $this->language = $language;
        return $this;
    }

    public function getProjectSubject(): ?string
    {
        return $this->projectSubject;
    }

    public function setProjectSubject(string $projectSubject): static
    {
        $this->projectSubject = $projectSubject;
        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;
        return $this;
    }

    public function getStartDate(): ?\DateTimeInterface
    {
        return $this->startDate;
    }

    public function setStartDate(\DateTimeInterface $startDate): static
    {
        $this->startDate = $startDate;
        return $this;
    }

    public function getEndDate(): ?\DateTimeInterface
    {
        return $this->endDate;
    }

    public function setEndDate(?\DateTimeInterface $endDate): static
    {
        $this->endDate = $endDate;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): static
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getWinnerId(): ?int
    {
        return $this->winnerId;
    }

    public function setWinnerId(?int $winnerId): static
    {
        $this->winnerId = $winnerId;
        return $this;
    }

    public function getWinnerRemarks(): ?string
    {
        return $this->winnerRemarks;
    }

    public function setWinnerRemarks(?string $winnerRemarks): static
    {
        $this->winnerRemarks = $winnerRemarks;
        return $this;
    }

    /**
     * @return Collection<int, CombatParticipant>
     */
    public function getParticipants(): Collection
    {
        return $this->participants;
    }

    public function addParticipant(CombatParticipant $participant): static
    {
        if (!$this->participants->contains($participant)) {
            $this->participants->add($participant);
            $participant->setCombat($this);
        }
        return $this;
    }

    public function removeParticipant(CombatParticipant $participant): static
    {
        if ($this->participants->removeElement($participant)) {
            if ($participant->getCombat() === $this) {
                $participant->setCombat(null);
            }
        }
        return $this;
    }

    public function getMaxParticipants(): ?int
    {
        return $this->maxParticipants;
    }

    public function setMaxParticipants(?int $maxParticipants): static
    {
        $this->maxParticipants = $maxParticipants;
        return $this;
    }

    public function getDurationHours(): ?int
    {
        return $this->durationHours;
    }

    public function setDurationHours(?int $durationHours): static
    {
        $this->durationHours = $durationHours;
        return $this;
    }
}