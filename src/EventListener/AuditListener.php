<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Entity\Account;
use App\Entity\AuditLog;
use App\Entity\Customer;
use App\Entity\FraudAlert;
use App\Entity\Transaction;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsDoctrineListener;
use Doctrine\ORM\Events;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Symfony\Bundle\SecurityBundle\Security;

#[AsDoctrineListener(event: Events::postPersist)]
final class AuditListener
{
    public function __construct(
        private readonly Security $security,
    ) {}

    public function postPersist(LifecycleEventArgs $args): void
    {
        $entity        = $args->getObject();
        $entityManager = $args->getObjectManager();

        $auditEntry = $this->buildAuditLog($entity);

        if ($auditEntry === null) {
            return;
        }

        $currentUser = $this->security->getUser();
        if ($currentUser instanceof User) {
            $auditEntry->setUser($currentUser);
        }

        $entityManager->persist($auditEntry);
        $entityManager->getUnitOfWork()->scheduleExtraUpdate($auditEntry, []);
    }

    private function buildAuditLog(object $entity): ?AuditLog
    {
        return match (true) {
            $entity instanceof Customer   => $this->logEntity('CUSTOMER_CREATED',    'customers',    $entity->getCustomerId()),
            $entity instanceof Account    => $this->logEntity('ACCOUNT_CREATED',     'accounts',     $entity->getAccountId()),
            $entity instanceof FraudAlert => $this->logEntity('FRAUD_ALERT_CREATED', 'fraud_alerts', $entity->getAlertId()),
            default => null,
        };
    }

    private function logEntity(string $action, string $table, ?int $recordId): AuditLog
    {
        $auditLog = new AuditLog();
        $auditLog->setAction($action);
        $auditLog->setRecordTable($table);
        $auditLog->setRecordId($recordId);
        $auditLog->setTimestamp(new \DateTime());

        return $auditLog;
    }
}
