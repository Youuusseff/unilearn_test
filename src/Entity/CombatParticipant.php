<?php

namespace App\Entity;

use App\Repository\CombatParticipantRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CombatParticipantRepository::class)]
class CombatParticipant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'participants')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Combat $combat = null;

    // For now, we'll use userId. Later you can create a proper User entity relationship
    #[ORM\Column]
    private ?int $userId = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $joinedAt = null;

    #[ORM\Column(nullable: true)]
    private ?float $score = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $aiRemarks = null; // AI feedback on their submission

    /**
     * @var Collection<int, CombatSubmission>
     */
    #[ORM\OneToMany(targetEntity: CombatSubmission::class, mappedBy: 'participant', orphanRemoval: true)]
    private Collection $submissions;

    #[ORM\Column(length: 50)]
    private ?string $status = null; // joined, submitted, evaluated

    public function __construct()
    {
        $this->submissions = new ArrayCollection();
        $this->joinedAt = new \DateTime();
        $this->status = 'joined';
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCombat(): ?Combat
    {
        return $this->combat;
    }

    public function setCombat(?Combat $combat): static
    {
        $this->combat = $combat;
        return $this;
    }

    public function getUserId(): ?int
    {
        return $this->userId;
    }

    public function setUserId(int $userId): static
    {
        $this->userId = $userId;
        return $this;
    }

    public function getJoinedAt(): ?\DateTimeInterface
    {
        return $this->joinedAt;
    }

    public function setJoinedAt(\DateTimeInterface $joinedAt): static
    {
        $this->joinedAt = $joinedAt;
        return $this;
    }

    public function getScore(): ?float
    {
        return $this->score;
    }

    public function setScore(?float $score): static
    {
        $this->score = $score;
        return $this;
    }

    public function getAiRemarks(): ?string
    {
        return $this->aiRemarks;
    }

    public function setAiRemarks(?string $aiRemarks): static
    {
        $this->aiRemarks = $aiRemarks;
        return $this;
    }

    /**
     * @return Collection<int, CombatSubmission>
     */
    public function getSubmissions(): Collection
    {
        return $this->submissions;
    }

    public function addSubmission(CombatSubmission $submission): static
    {
        if (!$this->submissions->contains($submission)) {
            $this->submissions->add($submission);
            $submission->setParticipant($this);
        }
        return $this;
    }

    public function removeSubmission(CombatSubmission $submission): static
    {
        if ($this->submissions->removeElement($submission)) {
            if ($submission->getParticipant() === $this) {
                $submission->setParticipant(null);
            }
        }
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
}