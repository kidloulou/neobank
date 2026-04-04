<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\FraudAlert;
use App\Entity\Transaction;
use Doctrine\ORM\EntityManagerInterface;

final class FraudAlertService
{
    private const THRESHOLD = 5000.00;

    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {}

    public function createIfNeeded(Transaction $transaction): ?FraudAlert
    {
        $amount = (float) $transaction->getAmount();

        if ($amount <= self::THRESHOLD) {
            return null;
        }

        $alert = new FraudAlert();
        $alert->setTransaction($transaction);
        $alert->setStatus('pending');
        $alert->setDetectionDate(new \DateTime());
        $alert->setReason(sprintf(
            'High amount detected: %.2f€ (threshold: %.2f€)',
            $amount,
            self::THRESHOLD
        ));

        $ratio = $amount / self::THRESHOLD;
        [$riskLevel, $riskScore] = $this->calculateRisk($ratio);

        $alert->setRiskLevel($riskLevel);
        $alert->setRiskScore((string) $riskScore);

        $this->entityManager->persist($alert);

        return $alert;
    }

    private function calculateRisk(float $ratio): array
    {
        return match (true) {
            $ratio >= 10.0 => ['critical', min(99.99, round($ratio * 9.5, 2))],
            $ratio >= 5.0  => ['high',     min(89.99, round($ratio * 8.0, 2))],
            $ratio >= 2.0  => ['medium',   min(69.99, round($ratio * 6.0, 2))],
            default        => ['low',      min(49.99, round($ratio * 4.0, 2))],
        };
    }
}
