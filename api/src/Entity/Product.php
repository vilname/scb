<?php

declare(strict_types=1);

namespace App\Entity;

use App\Util\Constant;
use App\Util\Enum\ProductStatus;
use Doctrine\ORM\Mapping as ORM;
use Exception;

#[ORM\Entity]
#[ORM\Table(name: 'products')]
#[ORM\Index(name: 'idx_product_category', columns: ['category_id'])]
#[ORM\Index(name: 'idx_product_status', columns: ['status'])]
#[ORM\Index(name: 'idx_product_price', columns: ['price'])]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50, unique: true)]
    private string $sku;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\Column(type: 'integer')]
    private int $price;

    #[ORM\Column(type: 'decimal', precision: 12, scale: 1, options: ['comment' => 'Количество на складе'])]
    private string $stock;

    #[ORM\Column(length: 20, options: ['comment' => 'Единица измерения'])]
    private string $unit;

    #[ORM\Column(enumType: ProductStatus::class)]
    private ProductStatus $status;

    #[ORM\ManyToOne(targetEntity: Category::class, inversedBy: 'products')]
    #[ORM\JoinColumn(name: 'category_id', referencedColumnName: 'id', nullable: false)]
    private ?Category $category = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getSku(): string
    {
        return $this->sku;
    }

    public function setSku(string $sku): void
    {
        $this->sku = $sku;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getPrice(): int
    {
        return $this->price;
    }

    public function setPrice(int $price): void
    {
        $this->price = $price;
    }

    public function getStock(): string
    {
        return $this->stock;
    }

    public function setStock(string $stock): void
    {
        $this->stock = $stock;
    }

    public function getUnit(): string
    {
        return $this->unit;
    }

    public function setUnit(string $unit): void
    {
        $this->unit = $unit;
    }

    public function getStatus(): ProductStatus
    {
        return $this->status;
    }

    public function setStatus(ProductStatus $status): void
    {
        $this->status = $status;
    }

    public function getCategory(): Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): self
    {
        $this->category = $category;

        return $this;
    }

    public function addCountStock(string $quantity): void
    {
        $this->stock = bcadd($this->getStock(), $quantity, 1);
        $this->getCategory()->incrementCount();
    }

    /**
     * @throws Exception
     */
    public function downCountStock(string $quantity): void
    {
        if (bccomp($this->getStock(), $quantity, 1) < 0) {
            throw new Exception(Constant::PRODUCT_LESS_THAN_ZERO_EXCEPTION);
        }

        $this->stock = bcsub($this->getStock(), $quantity, 1);
        $this->getCategory()->decrementCount();
    }
}
