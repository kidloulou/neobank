<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\AuditLogRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: AuditLogRepository::class)]
#[ORM\Table(name: 'audit_logs')]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['audit_log:list']],
            security: "is_granted('ROLE_ADMIN')"
        ),
        new Get(
            normalizationContext: ['groups' => ['audit_log:read']],
            security: "is_granted('ROLE_ADMIN')"
        ),
    ],
    normalizationContext: ['groups' => ['audit_log:read']]
)]
class AuditLog
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'log_id', type: Types::INTEGER)]
    #[Groups(['audit_log:read', 'audit_log:list'])]
    private ?int $logId = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'auditLogs')]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'user_id', nullable: true)]
    #[Groups(['audit_log:read', 'audit_log:list'])]
    private ?User $user = null;

    #[ORM\ManyToOne(targetEntity: Transaction::class, inversedBy: 'auditLogs')]
    #[ORM\JoinColumn(name: 'transaction_id', referencedColumnName: 'transaction_id', nullable: true)]
    #[Groups(['audit_log:read', 'audit_log:list'])]
    private ?Transaction $transaction = null;

    #[ORM\ManyToOne(targetEntity: FraudAlert::class, inversedBy: 'auditLogs')]
    #[ORM\JoinColumn(name: 'alert_id', referencedColumnName: 'alert_id', nullable: true)]
    #[Groups(['audit_log:read'])]
    private ?FraudAlert $alert = null;

    #[ORM\Column(name: 'action', type: Types::STRING, length: 100)]
    #[Assert\NotBlank(message: 'Action is required.')]
    #[Groups(['audit_log:read', 'audit_log:list'])]
    private string $action = '';

    #[ORM\Column(name: 'record_table', type: Types::STRING, length: 50, nullable: true)]
    #[Groups(['audit_log:read', 'audit_log:list'])]
    private ?string $recordTable = null;

    #[ORM\Column(name: 'record_id', type: Types::INTEGER, nullable: true)]
    #[Groups(['audit_log:read', 'audit_log:list'])]
    private ?int $recordId = null;

    #[ORM\Column(name: 'timestamp', type: Types::DATETIME_MUTABLE)]
    #[Groups(['audit_log:read', 'audit_log:list'])]
    private \DateTimeInterface $timestamp;

    public function __construct()
    {
        $this->timestamp = new \DateTime();
    }

    public function getLogId(): ?int
    {
        return $this->logId;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;
        return $this;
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

    public function getAlert(): ?FraudAlert
    {
        return $this->alert;
    }

    public function setAlert(?FraudAlert $alert): static
    {
        $this->alert = $alert;
        return $this;
    }

    public function getAction(): string
    {
        return $this->action;
    }

    public function setAction(string $action): static
    {
        $this->action = $action;
        return $this;
    }

    public function getRecordTable(): ?string
    {
        return $this->recordTable;
    }

    public function setRecordTable(?string $recordTable): static
    {
        $this->recordTable = $recordTable;
        return $this;
    }

    public function getRecordId(): ?int
    {
        return $this->recordId;
    }

    public function setRecordId(?int $recordId): static
    {
        $this->recordId = $recordId;
        return $this;
    }

    public function getTimestamp(): \DateTimeInterface
    {
        return $this->timestamp;
    }

    public function setTimestamp(\DateTimeInterface $timestamp): static
    {
        $this->timestamp = $timestamp;
        return $this;
    }
}
