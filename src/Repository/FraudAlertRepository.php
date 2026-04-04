<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\FraudAlert;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<FraudAlert>
 */
class FraudAlertRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, FraudAlert::class);
    }

    /**
     * Retourne les alertes en attente de traitement.
     *
     * @return FraudAlert[]
     */
    public function findPending(): array
    {
        return $this->findBy(['status' => 'pending'], ['detectionDate' => 'DESC']);
    }
}
