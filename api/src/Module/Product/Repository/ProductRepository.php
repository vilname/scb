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
            ->addSelect('category')
            ->join('p.category', 'category');

        if (!empty($query->getSort())) {
            $this->buildSort($query->getSort(), $builder);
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
            ->select('count(p.id)');

        if ($query->getCategoryIds() !== null) {
            $builder->join('p.category', 'category');
        }

        $this->buildWhere($query, $builder);

        return $builder
            ->getQuery()
            ->getSingleScalarResult();
    }

    private function buildWhere(ListQuery $query, QueryBuilder $builder): void
    {
        if (count($query->getCategoryIds()) !== 0) {
            $builder->andWhere('category.id in (:categoryIds)')
                ->setParameter('categoryIds', $query->getCategoryIds());
        }

        if (count($query->getStatuses()) !== 0) {
            $builder->andWhere('p.status in (:statuses)')
                ->setParameter('statuses', $query->getStatuses());
        }

        if ($query->getMinPrice() !== null) {
            $builder->andWhere('p.price >= :minPrice')
                ->setParameter('minPrice', $query->getMinPrice());
        }

        if ($query->getMaxPrice() !== null) {
            $builder->andWhere('p.price <= :maxPrice')
                ->setParameter('maxPrice', $query->getMaxPrice());
        }

        if ($query->getSearchNameOrSku() !== null) {
            $builder->andWhere(
                $builder->expr()->orX(
                    $builder->expr()->like('lower(p.name)', 'lower(:nameOrSku)'),
                    $builder->expr()->like('lower(p.sku)', 'lower(:nameOrSku)')
                )
            );
            $builder->setParameter('nameOrSku', '%'.$query->getSearchNameOrSku().'%');
        }

    }

    public function buildSort(string $sort, QueryBuilder $builder): void
    {
        $arrSort = explode(':', $sort);

        switch ($arrSort[0]) {
            case 'category.name':
                $builder->orderBy('category.name', $arrSort[1]);
                break;
            case 'p.status':
                $builder->orderBy('p.status', $arrSort[1]);
                break;
            case 'p.price':
                $builder->orderBy('p.price', $arrSort[1]);
                break;
            case 'p.name':
                $builder->orderBy('p.name', $arrSort[1]);
                break;
            case 'p.sku':
                $builder->orderBy('p.sku', $arrSort[1]);
                break;
        }
    }
}
