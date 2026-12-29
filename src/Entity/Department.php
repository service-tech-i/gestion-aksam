<?php

namespace App\Entity;

use App\Repository\DepartmentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;

#[ORM\Entity(repositoryClass: DepartmentRepository::class)]
#[UniqueEntity('name', message: 'This department name is already in use.')]
class Department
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

    #[ORM\OneToMany(targetEntity: Employee::class, mappedBy: 'department')]
    private Collection $employees;

    #[ORM\OneToMany(targetEntity: Device::class, mappedBy: 'department')]
    private Collection $devices;

    public function __construct()
    {
        $this->employees = new ArrayCollection();
        $this->devices = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function setName(string $name): static { $this->name = $name; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }

    /** @return Collection<int, Employee> */
    public function getEmployees(): Collection { return $this->employees; }
    public function addEmployee(Employee $employee): static
    {
        if (!$this->employees->contains($employee)) {
            $this->employees->add($employee);
            $employee->setDepartment($this);
        }
        return $this;
    }
    public function removeEmployee(Employee $employee): static
    {
        if ($this->employees->removeElement($employee) && $employee->getDepartment() === $this) {
            $employee->setDepartment(null);
        }
        return $this;
    }

    /** @return Collection<int, Device> */
    public function getDevices(): Collection { return $this->devices; }
    public function addDevice(Device $device): static
    {
        if (!$this->devices->contains($device)) {
            $this->devices->add($device);
            $device->setDepartment($this);
        }
        return $this;
    }
    public function removeDevice(Device $device): static
    {
        if ($this->devices->removeElement($device) && $device->getDepartment() === $this) {
            $device->setDepartment(null);
        }
        return $this;
    }
}
