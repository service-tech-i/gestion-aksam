<?php

namespace App\Entity;

use App\Repository\DeviceCategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: DeviceCategoryRepository::class)]
#[UniqueEntity('name', message: 'This device category name is already in use.')]
class DeviceCategory
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column(length: 150)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 150)]
    private string $name = '';
    #[ORM\Column(type: 'text', nullable: true)]
    #[Assert\Length(max: 5000)]
    private ?string $description = null;
    #[ORM\OneToMany(targetEntity: Device::class, mappedBy: 'category')]
    private Collection $devices;

    public function __construct() { $this->devices = new ArrayCollection(); }
    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function setName(string $name): static { $this->name = $name; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }
    /** @return Collection<int, Device> */
    public function getDevices(): Collection { return $this->devices; }
    public function addDevice(Device $device): static
    {
        if (!$this->devices->contains($device)) {
            $this->devices->add($device);
            $device->setCategory($this);
        }
        return $this;
    }
    public function removeDevice(Device $device): static
    {
        $this->devices->removeElement($device);
        return $this;
    }
    
}
