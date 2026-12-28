<?php

namespace App\Entity;

use App\Repository\WebsiteScheduleRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: WebsiteScheduleRepository::class)]
class WebsiteSchedule
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column(type: Types::JSON)]
    #[Assert\NotNull]
    #[Assert\Type('array')]
    #[Assert\All([new Assert\Choice(['choices' => ['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN']])])]
    private array $daysOfWeek = [];
    #[ORM\Column(type: 'time_immutable')]
    #[Assert\NotNull]
    private \DateTimeImmutable $checkTime;
    #[ORM\Column(length: 64)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 64)]
    private string $timezone = 'Africa/Casablanca';
    #[ORM\Column(options: ['default' => true])]
    private bool $isActive = true;
    #[ORM\ManyToOne(inversedBy: 'schedules')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Website $website = null;

    public function __construct() { $this->checkTime = new \DateTimeImmutable('00:00:00'); }
    public function getId(): ?int { return $this->id; }
    public function getDaysOfWeek(): array { return $this->daysOfWeek; }
    public function setDaysOfWeek(array $daysOfWeek): static { $this->daysOfWeek = $daysOfWeek; return $this; }
    public function getCheckTime(): \DateTimeImmutable { return $this->checkTime; }
    public function setCheckTime(\DateTimeImmutable $checkTime): static { $this->checkTime = $checkTime; return $this; }
    public function getTimezone(): string { return $this->timezone; }
    public function setTimezone(string $timezone): static { $this->timezone = $timezone; return $this; }
    public function isActive(): bool { return $this->isActive; }
    public function setIsActive(bool $isActive): static { $this->isActive = $isActive; return $this; }
    public function getWebsite(): ?Website { return $this->website; }
    public function setWebsite(?Website $website): static { $this->website = $website; return $this; }
}
