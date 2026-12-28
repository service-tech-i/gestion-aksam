<?php

namespace App\Entity;

use App\Enum\ResourceType;
use App\Repository\AlertHistoryRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: AlertHistoryRepository::class)]
class AlertHistory
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column(type: 'string', enumType: ResourceType::class, length: 20)]
    #[Assert\NotNull]
    private ResourceType $resourceType;
    #[ORM\Column]
    #[Assert\NotNull]
    #[Assert\Positive]
    private int $resourceId;
    #[ORM\Column(type: 'date_immutable')]
    #[Assert\NotNull]
    private \DateTimeImmutable $expirationDate;
    #[ORM\Column]
    #[Assert\NotNull]
    #[Assert\PositiveOrZero]
    private int $daysBefore = 0;
    #[ORM\Column(length: 30)]
    #[Assert\NotBlank]
    private string $channel = '';
    #[ORM\Column]
    #[Assert\NotNull]
    private \DateTimeImmutable $scheduledFor;
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $sentAt = null;
    #[ORM\Column(length: 30)]
    #[Assert\NotBlank]
    private string $status = 'PENDING';
    #[ORM\Column(type: 'text', nullable: true)]
    #[Assert\Length(max: 10000)]
    private ?string $errorMessage = null;

    public function __construct()
    {
        $this->resourceType = ResourceType::DOMAIN;
        $this->resourceId = 0;
        $this->expirationDate = new \DateTimeImmutable();
        $this->scheduledFor = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getResourceType(): ResourceType { return $this->resourceType; }
    public function setResourceType(ResourceType $resourceType): static { $this->resourceType = $resourceType; return $this; }
    public function getResourceId(): int { return $this->resourceId; }
    public function setResourceId(int $resourceId): static { $this->resourceId = $resourceId; return $this; }
    public function getExpirationDate(): \DateTimeImmutable { return $this->expirationDate; }
    public function setExpirationDate(\DateTimeImmutable $expirationDate): static { $this->expirationDate = $expirationDate; return $this; }
    public function getDaysBefore(): int { return $this->daysBefore; }
    public function setDaysBefore(int $daysBefore): static { $this->daysBefore = $daysBefore; return $this; }
    public function getChannel(): string { return $this->channel; }
    public function setChannel(string $channel): static { $this->channel = $channel; return $this; }
    public function getScheduledFor(): \DateTimeImmutable { return $this->scheduledFor; }
    public function setScheduledFor(\DateTimeImmutable $scheduledFor): static { $this->scheduledFor = $scheduledFor; return $this; }
    public function getSentAt(): ?\DateTimeImmutable { return $this->sentAt; }
    public function setSentAt(?\DateTimeImmutable $sentAt): static { $this->sentAt = $sentAt; return $this; }
    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): static { $this->status = $status; return $this; }
    public function getErrorMessage(): ?string { return $this->errorMessage; }
    public function setErrorMessage(?string $errorMessage): static { $this->errorMessage = $errorMessage; return $this; }
}
