<?php

namespace App\Entity;

use App\Repository\TelecomOperatorRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TelecomOperatorRepository::class)]
class TelecomOperator
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 150)]
    private string $name = '';
    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(max: 255)]
    private ?string $contact = null;
    #[ORM\Column(type: 'text', nullable: true)]
    #[Assert\Length(max: 10000)]
    private ?string $notes = null;
    #[ORM\OneToMany(targetEntity: TelecomSubscription::class, mappedBy: 'operator')]
    private Collection $subscriptions;

    public function __construct() { $this->subscriptions = new ArrayCollection(); }
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function setName(string $name): static { $this->name = $name; return $this; }
    public function getContact(): ?string { return $this->contact; }
    public function setContact(?string $contact): static { $this->contact = $contact; return $this; }
    public function getNotes(): ?string { return $this->notes; }
    public function setNotes(?string $notes): static { $this->notes = $notes; return $this; }
    /** @return Collection<int, TelecomSubscription> */
    public function getSubscriptions(): Collection { return $this->subscriptions; }
    public function addSubscription(TelecomSubscription $subscription): static
    {
        if (!$this->subscriptions->contains($subscription)) { $this->subscriptions->add($subscription); $subscription->setOperator($this); }
        return $this;
    }
    public function removeSubscription(TelecomSubscription $subscription): static
    {
        if ($this->subscriptions->removeElement($subscription) && $subscription->getOperator() === $this) { $subscription->setOperator(null); }
        return $this;
    }
}
