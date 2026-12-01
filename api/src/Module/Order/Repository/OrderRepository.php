<?php

declare(strict_types=1);

namespace App\Module\Order\Repository;

use App\Entity\Order;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\LockMode;
use Doctrine\Persistence\ManagerRegistry;

class OrderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Order::class);
    }

    public function findWithItemsAndProducts(int $id): ?Order
    {
        return $this->createQueryBuilder('o')
            ->addSelect('oi')
            ->addSelect('p')
            ->innerJoin('o.orderItems', 'oi')
            ->innerJoin('oi.product', 'p')
            ->where('o.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findWithItemsAndProductsForUpdate(int $id): ?Order
    {
        return $this->createQueryBuilder('o')
            ->addSelect('oi')
            ->addSelect('p')
            ->addSelect('c')
            ->innerJoin('o.orderItems', 'oi')
            ->innerJoin('oi.product', 'p')
            ->innerJoin('p.category', 'c')
            ->where('o.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->setLockMode(LockMode::PESSIMISTIC_WRITE)
            ->getOneOrNullResult();
    }
}
