<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\AuditLog;
use App\Entity\FraudAlert;
use App\Entity\Transaction;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;

final class AuditService
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {}

    public function log(
        ?User $user,
        string $action,
        ?string $recordTable = null,
        ?int $recordId = null,
        ?Transaction $transaction = null,
        ?FraudAlert $alert = null,
    ): AuditLog {
        $auditLog = new AuditLog();
        $auditLog->setUser($user);
        $auditLog->setAction($action);
        $auditLog->setRecordTable($recordTable);
        $auditLog->setRecordId($recordId);
        $auditLog->setTransaction($transaction);
        $auditLog->setAlert($alert);
        $auditLog->setTimestamp(new \DateTime());

        $this->entityManager->persist($auditLog);

        return $auditLog;
    }
}
