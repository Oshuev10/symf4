<?php

namespace App\Repository;

use App\Entity\Warehouse;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Warehouse>
 */
class WarehouseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Warehouse::class);
    }

    /**
     * Склады с количеством товаров на каждом.
     * Результат: [0 => Warehouse, 'productsCount' => int]
     */
    public function findWithProductCount(): array
    {
        return $this->createQueryBuilder('w')
            ->select('w', 'COUNT(p.id) AS productsCount')
            ->leftJoin('w.products', 'p')
            ->groupBy('w.id')
            ->orderBy('w.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}