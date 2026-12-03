<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Product;
use App\Util\Enum\ProductStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CategoryProductFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $categoryNames = ['Электроника', 'Одежда', 'Книги', 'Спорт', 'Дом и сад'];
        $categories = [];

        foreach ($categoryNames as $name) {
            $category = new Category();
            $category->setName($name);
            $category->setCount(0);
            $manager->persist($category);
            $categories[] = $category;
        }

        $manager->flush();

        $units = ['шт', 'т', 'л', 'упак'];
        $statuses = [ProductStatus::ACTIVE, ProductStatus::ARCHIVED, ProductStatus::OUT_OF_STOCK];

        for ($i = 1; $i <= 1200; $i++) {
            $category = $categories[array_rand($categories)];

            $product = new Product();
            $product->setSku('SKU-' . str_pad((string)$i, 5, '0', STR_PAD_LEFT));
            $product->setName('Товар ' . $i . ' (' . $category->getName() . ')');

            $product->setPrice(random_int(1100, 100000));

            $unit = $units[array_rand($units)];
            $product->setUnit($unit);

            $stock = $unit === 'т'
                ? number_format(random_int(0, 100_000) / 1000, 1, '.', '')
                : (string) random_int(0, 100);
            $product->setStock($stock);


            $product->setStatus($statuses[array_rand($statuses)]);
            $product->setCategory($category);

            $category->incrementCount();

            $manager->persist($product);
        }

        $manager->flush();
    }
}
