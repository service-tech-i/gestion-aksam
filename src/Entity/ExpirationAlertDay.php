<?php

namespace App\Entity;

use App\Repository\ExpirationAlertDayRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ExpirationAlertDayRepository::class)]
#[ORM\Table(name: 'expiration_alert_day')]
#[ORM\UniqueConstraint(name: 'UNIQ_ALERT_POLICY_DAY', columns: ['policy_id', 'days_before'])]
class ExpirationAlertDay
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column]
    #[Assert\NotNull]
    #[Assert\PositiveOrZero]
    private int $daysBefore = 0;
    #[ORM\ManyToOne(inversedBy: 'days')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?ExpirationAlertPolicy $policy = null;

    public function getId(): ?int { return $this->id; }
    public function getDaysBefore(): int { return $this->daysBefore; }
    public function setDaysBefore(int $daysBefore): static { $this->daysBefore = $daysBefore; return $this; }
    public function getPolicy(): ?ExpirationAlertPolicy { return $this->policy; }
    public function setPolicy(?ExpirationAlertPolicy $policy): static { $this->policy = $policy; return $this; }
}
