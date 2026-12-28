<?php

namespace App\Entity;

use App\Repository\HostingExpirationRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: HostingExpirationRepository::class)]
class HostingExpiration
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 150)]
    private string $name = '';
    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 150)]
    private string $plan = '';
    #[ORM\Column(type: 'date_immutable')]
    #[Assert\NotNull]
    private \DateTimeImmutable $expirationDate;
    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;
    #[ORM\Column]
    private \DateTimeImmutable $updatedAt;
    
    #[ORM\OneToMany(
    mappedBy: 'hosting',
    targetEntity: Domain::class
)]
private Collection $domains;

public function __construct()
{
    $this->domains = new ArrayCollection();

   $now = new \DateTimeImmutable();
        $this->expirationDate = $now;
        $this->createdAt = $now;
        $this->updatedAt = $now;
}

public function getDomains(): Collection
{
    return $this->domains;
}

    #[ORM\PrePersist]
    public function onPrePersist(): void { $this->updatedAt = new \DateTimeImmutable(); }
    #[ORM\PreUpdate]
    public function onPreUpdate(): void { $this->updatedAt = new \DateTimeImmutable(); }

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function setName(string $name): static { $this->name = $name; return $this; }
    public function getPlan(): string { return $this->plan; }
    public function setPlan(string $plan): static { $this->plan = $plan; return $this; }
    public function getExpirationDate(): \DateTimeImmutable { return $this->expirationDate; }
    public function setExpirationDate(\DateTimeImmutable $expirationDate): static { $this->expirationDate = $expirationDate; return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $createdAt): static { $this->createdAt = $createdAt; return $this; }
    public function getUpdatedAt(): \DateTimeImmutable { return $this->updatedAt; }
    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static { $this->updatedAt = $updatedAt; return $this; }
}
