<?php

namespace App\Entity;

use App\Enum\SubscriptionType;
use App\Repository\TelecomSubscriptionRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TelecomSubscriptionRepository::class)]
class TelecomSubscription
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 150)]
    private string $name = '';
    #[ORM\Column(type: 'string', enumType: SubscriptionType::class, length: 20)]
    #[Assert\NotNull]
    private SubscriptionType $type = SubscriptionType::MOBILE;
    #[ORM\Column(length: 150, nullable: true)]
    #[Assert\Length(max: 150)]
    private ?string $reference = null;
    #[ORM\Column(length: 50, nullable: true)]
    #[Assert\Length(max: 50)]
    private ?string $phoneNumber = null;
    #[ORM\Column(type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $startDate = null;
    #[ORM\Column(type: 'date_immutable')]
    #[Assert\NotNull]
    private \DateTimeImmutable $expirationDate;
    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    #[Assert\NotBlank]
    #[Assert\PositiveOrZero]
    private string $price = '0.00';
    #[ORM\Column(length: 30)]
    #[Assert\NotBlank]
    private string $status = 'ACTIVE';
    #[ORM\Column(type: 'text', nullable: true)]
    #[Assert\Length(max: 10000)]
    private ?string $notes = null;
    #[ORM\ManyToOne(inversedBy: 'subscriptions')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?TelecomOperator $operator = null;

    public function __construct() { $this->expirationDate = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function setName(string $name): static { $this->name = $name; return $this; }
    public function getType(): SubscriptionType { return $this->type; }
    public function setType(SubscriptionType $type): static { $this->type = $type; return $this; }
    public function getReference(): ?string { return $this->reference; }
    public function setReference(?string $reference): static { $this->reference = $reference; return $this; }
    public function getPhoneNumber(): ?string { return $this->phoneNumber; }
    public function setPhoneNumber(?string $phoneNumber): static { $this->phoneNumber = $phoneNumber; return $this; }
    public function getStartDate(): ?\DateTimeImmutable { return $this->startDate; }
    public function setStartDate(?\DateTimeImmutable $startDate): static { $this->startDate = $startDate; return $this; }
    public function getExpirationDate(): \DateTimeImmutable { return $this->expirationDate; }
    public function setExpirationDate(\DateTimeImmutable $expirationDate): static { $this->expirationDate = $expirationDate; return $this; }
    public function getPrice(): string { return $this->price; }
    public function setPrice(string $price): static { $this->price = $price; return $this; }
    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): static { $this->status = $status; return $this; }
    public function getNotes(): ?string { return $this->notes; }
    public function setNotes(?string $notes): static { $this->notes = $notes; return $this; }
    public function getOperator(): ?TelecomOperator { return $this->operator; }
    public function setOperator(?TelecomOperator $operator): static { $this->operator = $operator; return $this; }
}
