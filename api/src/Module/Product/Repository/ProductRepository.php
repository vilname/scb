<?php

declare(strict_types=1);

namespace App\Module\Product\Repository;

use App\Entity\Product;
use App\Module\Product\Query\List\ListQuery;
use App\Util\Dto\PaginationDto;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    /**
     * @param ListQuery $query
     * @param PaginationDto $paginationDto
     * @return Product[]
     */
    public function findByFilterAndPagination(ListQuery $query, PaginationDto $paginationDto): array
    {
        $builder = $this->createQueryBuilder('p')
            ->join('p.category', 'category');

        if (!empty($query->getSort())) {
            $this->buildSort($query->getSort(), $query->getOrder(), $builder);
        }

        $this->buildWhere($query, $builder);

        return $builder
            ->setFirstResult($paginationDto->offset)
            ->setMaxResults($paginationDto->limit)
            ->getQuery()
            ->getResult();
    }

    public function getCount(ListQuery $query): int
    {
        $builder = $this->createQueryBuilder('p')
            ->select('count(f.id)');

        if ($query->getCategoryId() !== null) {
            $builder->join('p.category', 'category');
        }

        $this->buildWhere($query, $builder);

        return $builder
            ->getQuery()
            ->getSingleScalarResult();
    }

    private function buildWhere(ListQuery $query, QueryBuilder $builder): void
    {
        if ($query->getCategoryId() !== null) {
            $builder->andWhere('category.id = :categoryId')
                ->setParameter('categoryId', $query->getCategoryId());
        }

        if ($query->getStatus() !== null) {
            $builder->andWhere('p.status = :status')
                ->setParameter('status', $query->getStatus()->value);
        }

        if ($query->getMinPrice() !== null) {
            $builder->andWhere('p.price >= :price')
                ->setParameter('price', $query->getMinPrice());
        }

        if ($query->getMaxPrice() !== null) {
            $builder->andWhere('p.price <= :price')
                ->setParameter('price', $query->getMaxPrice());
        }

        if ($query->getSearchNameOrSku() !== null) {
            $builder->andWhere('lower(p.name) LIKE lower(:nameOrSku)');
            $builder->orWhere('lower(p.sku) LIKE lower(:nameOrSku)');
            $builder->setParameter('nameOrSku', '%'.$query->getSearchNameOrSku().'%');
        }

    }

    public function buildSort(string $sort, string $order, QueryBuilder $builder): void
    {
        switch ($sort) {
            case 'category.name':
                $builder->orderBy('category.name', $order);
                break;
            case 'p.status':
                $builder->orderBy('p.status', $order);
                break;
            case 'p.price':
                $builder->orderBy('p.price', $order);
                break;
            case 'p.name':
                $builder->orderBy('p.name', $order);
                break;
            case 'p.sku':
                $builder->orderBy('p.sku', $order);
                break;
        }
    }
}
