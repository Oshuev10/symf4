<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Введите название товара.')]
    #[Assert\Length(max: 255, maxMessage: 'Название не длиннее {{ limit }} символов.')]
    private string $name;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Assert\Length(max: 2000, maxMessage: 'Описание не длиннее {{ limit }} символов.')]
    private ?string $description = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    #[Assert\NotBlank(message: 'Укажите цену.')]
    #[Assert\Positive(message: 'Цена должна быть больше нуля.')]
    private string $price;

    #[ORM\Column(type: 'decimal', precision: 8, scale: 3)]
    #[Assert\NotBlank(message: 'Укажите вес.')]
    #[Assert\Positive(message: 'Вес должен быть больше нуля.')]
    private string $weight;

    #[ORM\ManyToOne(inversedBy: 'products')]
    #[ORM\JoinColumn(nullable: false)]
    #[Assert\NotNull(message: 'Выберите склад.')]
    private ?Warehouse $warehouse = null;

    public function __construct(string $name = '', string $price = '0.00', string $weight = '0.000')
    {
        $this->name = $name;
        $this->price = $price;
        $this->weight = $weight;
    }

    public function getId(): ?int { return $this->id; }

    public function getName(): string { return $this->name; }
    public function setName(string $name): void { $this->name = $name; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): void { $this->description = $description; }

    public function getPrice(): string { return $this->price; }
    public function setPrice(string $price): void { $this->price = $price; }

    public function getWeight(): string { return $this->weight; }
    public function setWeight(string $weight): void { $this->weight = $weight; }

    public function getWarehouse(): ?Warehouse { return $this->warehouse; }
    public function setWarehouse(?Warehouse $warehouse): void { $this->warehouse = $warehouse; }
}