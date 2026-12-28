<?php

namespace App\Entity;

use App\Repository\MonitoringIncidentRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: MonitoringIncidentRepository::class)]
class MonitoringIncident
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column]
    private \DateTimeImmutable $startedAt;
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $resolvedAt = null;
    #[ORM\Column(length: 30)]
    #[Assert\NotBlank]
    private string $status = 'OPEN';
    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank]
    #[Assert\Length(max: 10000)]
    private string $description = '';
    #[ORM\ManyToOne(inversedBy: 'incidents')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Website $website = null;

    public function __construct() { $this->startedAt = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function getStartedAt(): \DateTimeImmutable { return $this->startedAt; }
    public function setStartedAt(\DateTimeImmutable $startedAt): static { $this->startedAt = $startedAt; return $this; }
    public function getResolvedAt(): ?\DateTimeImmutable { return $this->resolvedAt; }
    public function setResolvedAt(?\DateTimeImmutable $resolvedAt): static { $this->resolvedAt = $resolvedAt; return $this; }
    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): static { $this->status = $status; return $this; }
    public function getDescription(): string { return $this->description; }
    public function setDescription(string $description): static { $this->description = $description; return $this; }
    public function getWebsite(): ?Website { return $this->website; }
    public function setWebsite(?Website $website): static { $this->website = $website; return $this; }
}
