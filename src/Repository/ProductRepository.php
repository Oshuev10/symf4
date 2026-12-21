<?php

namespace App\Repository;

use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 */
class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    /**
     * Все товары сразу с данными склада (одним запросом).
     */
    public function findAllWithWarehouse(): array
    {
        return $this->createQueryBuilder('p')
            ->addSelect('w')
            ->join('p.warehouse', 'w')
            ->orderBy('p.name', 'ASC')
            ->getQuery()
            ->getResult();
    }
}