<?php

namespace App\Entity;

use App\Repository\DeviceRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: DeviceRepository::class)]
#[ORM\Table(name: 'device')]
#[ORM\UniqueConstraint(name: 'UNIQ_DEVICE_ASSET_REFERENCE', columns: ['asset_reference'])]
#[UniqueEntity(fields: ['assetReference'], message: 'This asset reference is already in use.')]
class Device
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;
    #[ORM\Column(length: 100, unique: true)]
    #[Assert\NotBlank]
    #[Assert\Length(max: 100)]
    private string $assetReference = '';
    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    private ?string $brand = null;
    #[ORM\Column(length: 100, nullable: true)]
    #[Assert\Length(max: 100)]
    private ?string $model = null;
    #[ORM\Column(length: 150, nullable: true)]
    #[Assert\Length(max: 150)]
    private ?string $serialNumber = null;
    #[ORM\Column(length: 17, nullable: true)]
    #[Assert\Length(max: 17)]
    private ?string $macAddress = null;
    #[ORM\Column(length: 45, nullable: true)]
    #[Assert\Ip]
    #[Assert\Length(max: 45)]
    private ?string $ipAddress = null;
    #[ORM\Column(type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $purchaseDate = null;
    #[ORM\Column(type: 'date_immutable', nullable: true)]
    private ?\DateTimeImmutable $warrantyExpiration = null;
    #[ORM\Column(length: 30)]
    #[Assert\NotBlank]
    private string $status = 'AVAILABLE';
    #[ORM\Column(type: 'text', nullable: true)]
    #[Assert\Length(max: 10000)]
    private ?string $notes = null;

    #[ORM\ManyToOne(inversedBy: 'devices')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'RESTRICT')]
    private DeviceCategory $category;

    #[ORM\ManyToOne(inversedBy: 'devices')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Employee $employee = null;
    #[ORM\ManyToOne(inversedBy: 'devices')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    private ?Department $department = null;

    public function getId(): ?int { return $this->id; }
    public function getAssetReference(): string { return $this->assetReference; }
    public function setAssetReference(string $assetReference): static { $this->assetReference = $assetReference; return $this; }
    public function getBrand(): ?string { return $this->brand; }
    public function setBrand(?string $brand): static { $this->brand = $brand; return $this; }
    public function getModel(): ?string { return $this->model; }
    public function setModel(?string $model): static { $this->model = $model; return $this; }
    public function getSerialNumber(): ?string { return $this->serialNumber; }
    public function setSerialNumber(?string $serialNumber): static { $this->serialNumber = $serialNumber; return $this; }
    public function getMacAddress(): ?string { return $this->macAddress; }
    public function setMacAddress(?string $macAddress): static { $this->macAddress = $macAddress; return $this; }
    public function getIpAddress(): ?string { return $this->ipAddress; }
    public function setIpAddress(?string $ipAddress): static { $this->ipAddress = $ipAddress; return $this; }
    public function getPurchaseDate(): ?\DateTimeImmutable { return $this->purchaseDate; }
    public function setPurchaseDate(?\DateTimeImmutable $purchaseDate): static { $this->purchaseDate = $purchaseDate; return $this; }
    public function getWarrantyExpiration(): ?\DateTimeImmutable { return $this->warrantyExpiration; }
    public function setWarrantyExpiration(?\DateTimeImmutable $warrantyExpiration): static { $this->warrantyExpiration = $warrantyExpiration; return $this; }
    public function getStatus(): string { return $this->status; }
    public function setStatus(string $status): static { $this->status = $status; return $this; }
    public function getNotes(): ?string { return $this->notes; }
    public function setNotes(?string $notes): static { $this->notes = $notes; return $this; }
    public function getCategory(): ?DeviceCategory { return $this->category; }
    public function setCategory(?DeviceCategory $category): static { $this->category = $category; return $this; }
    public function getEmployee(): ?Employee { return $this->employee; }
    public function setEmployee(?Employee $employee): static { $this->employee = $employee; return $this; }
    public function getDepartment(): ?Department { return $this->department; }
    public function setDepartment(?Department $department): static { $this->department = $department; return $this; }
}
