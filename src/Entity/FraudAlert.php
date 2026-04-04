<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use App\Repository\FraudAlertRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: FraudAlertRepository::class)]
#[ORM\Table(name: 'fraud_alerts')]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['fraud_alert:list']],
            security: "is_granted('ROLE_SUPPORT')"
        ),
        new Get(
            normalizationContext: ['groups' => ['fraud_alert:read']],
            security: "is_granted('ROLE_SUPPORT')"
        ),
        new Patch(
            normalizationContext: ['groups' => ['fraud_alert:read']],
            denormalizationContext: ['groups' => ['fraud_alert:write']],
            security: "is_granted('ROLE_ADMIN')"
        ),
    ],
    normalizationContext: ['groups' => ['fraud_alert:read']]
)]
class FraudAlert
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'alert_id', type: Types::INTEGER)]
    #[Groups(['fraud_alert:read', 'fraud_alert:list', 'audit_log:read'])]
    private ?int $alertId = null;

    #[ORM\ManyToOne(targetEntity: Transaction::class, inversedBy: 'fraudAlerts')]
    #[ORM\JoinColumn(name: 'transaction_id', referencedColumnName: 'transaction_id', nullable: false)]
    #[Groups(['fraud_alert:read', 'fraud_alert:list'])]
    private ?Transaction $transaction = null;

    #[ORM\Column(
        name: 'risk_level',
        type: Types::STRING,
        columnDefinition: "ENUM('low','medium','high','critical') DEFAULT 'medium'"
    )]
    #[Assert\Choice(
        choices: ['low', 'medium', 'high', 'critical'],
        message: "Risk level must be 'low', 'medium', 'high' or 'critical'."
    )]
    #[Groups(['fraud_alert:read', 'fraud_alert:list', 'fraud_alert:write'])]
    private string $riskLevel = 'medium';

    #[ORM\Column(name: 'risk_score', type: Types::DECIMAL, precision: 5, scale: 2, nullable: true)]
    #[Groups(['fraud_alert:read', 'fraud_alert:list'])]
    private ?string $riskScore = null;

    #[ORM\Column(name: 'reason', type: Types::TEXT, nullable: true)]
    #[Groups(['fraud_alert:read', 'fraud_alert:list'])]
    private ?string $reason = null;

    #[ORM\Column(
        name: 'status',
        type: Types::STRING,
        columnDefinition: "ENUM('pending','reviewed','confirmed','dismissed') DEFAULT 'pending'"
    )]
    #[Assert\Choice(
        choices: ['pending', 'reviewed', 'confirmed', 'dismissed'],
        message: "Status must be 'pending', 'reviewed', 'confirmed' or 'dismissed'."
    )]
    #[Groups(['fraud_alert:read', 'fraud_alert:list', 'fraud_alert:write'])]
    private string $status = 'pending';

    #[ORM\Column(name: 'detection_date', type: Types::DATETIME_MUTABLE)]
    #[Groups(['fraud_alert:read', 'fraud_alert:list'])]
    private \DateTimeInterface $detectionDate;

    #[ORM\OneToMany(targetEntity: AuditLog::class, mappedBy: 'alert')]
    private Collection $auditLogs;

    public function __construct()
    {
        $this->detectionDate = new \DateTime();
        $this->auditLogs = new ArrayCollection();
    }

    public function getAlertId(): ?int
    {
        return $this->alertId;
    }

    public function getTransaction(): ?Transaction
    {
        return $this->transaction;
    }

    public function setTransaction(?Transaction $transaction): static
    {
        $this->transaction = $transaction;
        return $this;
    }

    public function getRiskLevel(): string
    {
        return $this->riskLevel;
    }

    public function setRiskLevel(string $riskLevel): static
    {
        $this->riskLevel = $riskLevel;
        return $this;
    }

    public function getRiskScore(): ?string
    {
        return $this->riskScore;
    }

    public function setRiskScore(?string $riskScore): static
    {
        $this->riskScore = $riskScore;
        return $this;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }

    public function setReason(?string $reason): static
    {
        $this->reason = $reason;
        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;
        return $this;
    }

    public function getDetectionDate(): \DateTimeInterface
    {
        return $this->detectionDate;
    }

    public function setDetectionDate(\DateTimeInterface $detectionDate): static
    {
        $this->detectionDate = $detectionDate;
        return $this;
    }

    public function getAuditLogs(): Collection
    {
        return $this->auditLogs;
    }
}
