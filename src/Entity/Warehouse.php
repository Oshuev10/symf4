<?php

namespace App\Entity;

use App\Repository\WarehouseRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: WarehouseRepository::class)]
class Warehouse
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Введите название склада.')]
    private string $name;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Введите адрес склада.')]
    private string $address;

    /** @var Collection<int, Product> */
    #[ORM\OneToMany(targetEntity: Product::class, mappedBy: 'warehouse')]
    private Collection $products;

    public function __construct(string $name = '', string $address = '')
    {
        $this->name = $name;
        $this->address = $address;
        $this->products = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getAddress(): string { return $this->address; }

    /** @return Collection<int, Product> */
    public function getProducts(): Collection { return $this->products; }

    public function __toString(): string
    {
        return $this->name;
    }
}