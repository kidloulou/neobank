<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\TransactionType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<TransactionType>
 */
class TransactionTypeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, TransactionType::class);
    }

    /**
     * Trouve un type de transaction par son code (ex: 'TRANS_INT').
     */
    public function findByCode(string $code): ?TransactionType
    {
        return $this->findOneBy(['code' => $code]);
    }
}
