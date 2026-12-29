<?php

namespace App\Entity;

use App\Repository\WebsiteCheckRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: WebsiteCheckRepository::class)]
class WebsiteCheck
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column]
    private \DateTimeImmutable $checkedAt;
    #[ORM\Column(nullable: true)]
    #[Assert\Range(min: 100, max: 599)]
    private ?int $httpStatusCode = null;
    #[ORM\Column(nullable: true)]
    #[Assert\PositiveOrZero]
    private ?int $responseTime = null;
    #[ORM\Column]
    private bool $isAvailable = false;
    #[ORM\Column(type: 'text', nullable: true)]
    #[Assert\Length(max: 10000)]
    private ?string $errorMessage = null;
    #[ORM\ManyToOne(inversedBy: 'checks')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Website $website = null;
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?WebsiteSchedule $schedule = null;

    public function __construct() { $this->checkedAt = new \DateTimeImmutable(); }
    public function getId(): ?int { return $this->id; }
    public function getCheckedAt(): \DateTimeImmutable { return $this->checkedAt; }
    public function setCheckedAt(\DateTimeImmutable $checkedAt): static { $this->checkedAt = $checkedAt; return $this; }
    public function getHttpStatusCode(): ?int { return $this->httpStatusCode; }
    public function setHttpStatusCode(?int $httpStatusCode): static { $this->httpStatusCode = $httpStatusCode; return $this; }
    public function getResponseTime(): ?int { return $this->responseTime; }
    public function setResponseTime(?int $responseTime): static { $this->responseTime = $responseTime; return $this; }
    public function isAvailable(): bool { return $this->isAvailable; }
    public function setIsAvailable(bool $isAvailable): static { $this->isAvailable = $isAvailable; return $this; }
    public function getErrorMessage(): ?string { return $this->errorMessage; }
    public function setErrorMessage(?string $errorMessage): static { $this->errorMessage = $errorMessage; return $this; }
    public function getWebsite(): ?Website { return $this->website; }
    public function setWebsite(?Website $website): static { $this->website = $website; return $this; }
    public function getSchedule(): ?WebsiteSchedule { return $this->schedule; }
    public function setSchedule(?WebsiteSchedule $schedule): static { $this->schedule = $schedule; return $this; }
}
