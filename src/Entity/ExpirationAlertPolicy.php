<?php

namespace App\Entity;

use App\Enum\AlertTargetType;
use App\Enum\ResourceType;
use App\Repository\ExpirationAlertPolicyRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: ExpirationAlertPolicyRepository::class)]
#[ORM\Table(name: 'expiration_alert_policy')]
#[ORM\UniqueConstraint(name: 'UNIQ_ALERT_POLICY_TARGET', columns: ['resource_type', 'target_type', 'target_id'])]
class ExpirationAlertPolicy
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column(type: 'string', enumType: ResourceType::class, length: 20)]
    #[Assert\NotNull]
    private ResourceType $resourceType;
    #[ORM\Column(type: 'string', enumType: AlertTargetType::class, length: 20)]
    #[Assert\NotNull]
    private AlertTargetType $targetType;
    #[ORM\Column(nullable: true)]
    #[Assert\PositiveOrZero]
    private ?int $targetId = null;
    #[ORM\Column(options: ['default' => true])]
    private bool $enabled = true;
    #[ORM\Column(type: 'time_immutable')]
    #[Assert\NotNull]
    private \DateTimeImmutable $notificationTime;
    #[ORM\Column(length: 64, options: ['default' => 'Africa/Casablanca'])]
    #[Assert\NotBlank]
    #[Assert\Length(max: 64)]
    private string $timezone = 'Africa/Casablanca';
    #[ORM\Column]
    private \DateTimeImmutable $createdAt;
    #[ORM\ManyToOne(inversedBy: 'expirationAlertPolicies')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?User $user = null;
    #[ORM\OneToMany(targetEntity: ExpirationAlertDay::class, mappedBy: 'policy', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $days;

    public function __construct()
    {
        $this->resourceType = ResourceType::DOMAIN;
        $this->targetType = AlertTargetType::GLOBAL;
        $this->notificationTime = new \DateTimeImmutable('09:00:00');
        $this->createdAt = new \DateTimeImmutable();
        $this->days = new ArrayCollection();
    }

    #[Assert\Callback]
    public function validateTarget(ExecutionContextInterface $context): void
    {
        if ($this->targetType === AlertTargetType::GLOBAL && $this->targetId !== null) {
            $context->buildViolation('A global policy must not have a target ID.')
                ->atPath('targetId')
                ->addViolation();
        }
        if ($this->targetType === AlertTargetType::INDIVIDUAL && $this->targetId === null) {
            $context->buildViolation('An individual policy requires a target ID.')
                ->atPath('targetId')
                ->addViolation();
        }
    }

    public function getId(): ?int { return $this->id; }
    public function getResourceType(): ResourceType { return $this->resourceType; }
    public function setResourceType(ResourceType $resourceType): static { $this->resourceType = $resourceType; return $this; }
    public function getTargetType(): AlertTargetType { return $this->targetType; }
    public function setTargetType(AlertTargetType $targetType): static { $this->targetType = $targetType; return $this; }
    public function getTargetId(): ?int { return $this->targetId; }
    public function setTargetId(?int $targetId): static { $this->targetId = $targetId; return $this; }
    public function isEnabled(): bool { return $this->enabled; }
    public function setEnabled(bool $enabled): static { $this->enabled = $enabled; return $this; }
    public function getNotificationTime(): \DateTimeImmutable { return $this->notificationTime; }
    public function setNotificationTime(\DateTimeImmutable $notificationTime): static { $this->notificationTime = $notificationTime; return $this; }
    public function getTimezone(): string { return $this->timezone; }
    public function setTimezone(string $timezone): static { $this->timezone = $timezone; return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $createdAt): static { $this->createdAt = $createdAt; return $this; }
    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $user): static { $this->user = $user; return $this; }
    /** @return Collection<int, ExpirationAlertDay> */
    public function getDays(): Collection { return $this->days; }
    public function addDay(ExpirationAlertDay $day): static
    {
        if (!$this->days->contains($day)) { $this->days->add($day); $day->setPolicy($this); }
        return $this;
    }
    public function removeDay(ExpirationAlertDay $day): static
    {
        if ($this->days->removeElement($day) && $day->getPolicy() === $this) { $day->setPolicy(null); }
        return $this;
    }
}
