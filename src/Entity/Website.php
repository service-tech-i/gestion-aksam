<?php

namespace App\Entity;

use App\Repository\WebsiteRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: WebsiteRepository::class)]
class Website
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 150)]
    private string $name = '';
    #[ORM\Column(length: 2048)]
    #[Assert\NotBlank]
    #[Assert\Url]
    #[Assert\Length(max: 2048)]
    private string $url = '';
    #[ORM\Column(options: ['default' => true])]
    private bool $isActive = true;
    #[ORM\Column(type: 'text', nullable: true)]
    #[Assert\Length(max: 10000)]
    private ?string $notes = null;
    #[ORM\Column]
    private \DateTimeImmutable $createdAt;
    #[ORM\OneToMany(targetEntity: WebsiteSchedule::class, mappedBy: 'website', cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $schedules;
    #[ORM\OneToMany(targetEntity: WebsiteCheck::class, mappedBy: 'website', cascade: ['remove'], orphanRemoval: true)]
    private Collection $checks;
    #[ORM\OneToMany(targetEntity: MonitoringIncident::class, mappedBy: 'website', cascade: ['remove'], orphanRemoval: true)]
    private Collection $incidents;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->schedules = new ArrayCollection();
        $this->checks = new ArrayCollection();
        $this->incidents = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function setName(string $name): static { $this->name = $name; return $this; }
    public function getUrl(): string { return $this->url; }
    public function setUrl(string $url): static { $this->url = $url; return $this; }
    public function isActive(): bool { return $this->isActive; }
    public function setIsActive(bool $isActive): static { $this->isActive = $isActive; return $this; }
    public function getNotes(): ?string { return $this->notes; }
    public function setNotes(?string $notes): static { $this->notes = $notes; return $this; }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $createdAt): static { $this->createdAt = $createdAt; return $this; }

    /** @return Collection<int, WebsiteSchedule> */
    public function getSchedules(): Collection { return $this->schedules; }
    public function addSchedule(WebsiteSchedule $schedule): static
    {
        if (!$this->schedules->contains($schedule)) { $this->schedules->add($schedule); $schedule->setWebsite($this); }
        return $this;
    }
    public function removeSchedule(WebsiteSchedule $schedule): static
    {
        if ($this->schedules->removeElement($schedule) && $schedule->getWebsite() === $this) { $schedule->setWebsite(null); }
        return $this;
    }
    /** @return Collection<int, WebsiteCheck> */
    public function getChecks(): Collection { return $this->checks; }
    public function addCheck(WebsiteCheck $check): static
    {
        if (!$this->checks->contains($check)) { $this->checks->add($check); $check->setWebsite($this); }
        return $this;
    }
    public function removeCheck(WebsiteCheck $check): static
    {
        if ($this->checks->removeElement($check) && $check->getWebsite() === $this) { $check->setWebsite(null); }
        return $this;
    }
    /** @return Collection<int, MonitoringIncident> */
    public function getIncidents(): Collection { return $this->incidents; }
    public function addIncident(MonitoringIncident $incident): static
    {
        if (!$this->incidents->contains($incident)) { $this->incidents->add($incident); $incident->setWebsite($this); }
        return $this;
    }
    public function removeIncident(MonitoringIncident $incident): static
    {
        if ($this->incidents->removeElement($incident) && $incident->getWebsite() === $this) { $incident->setWebsite(null); }
        return $this;
    }
}
