<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use App\Repository\TransactionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TransactionRepository::class)]
#[ORM\Table(name: 'transactions')]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['transaction:list']],
            security: "is_granted('ROLE_SUPPORT')"
        ),
        new Post(
            normalizationContext: ['groups' => ['transaction:read']],
            denormalizationContext: ['groups' => ['transaction:write']],
            security: "is_granted('ROLE_ADMIN')"
        ),
        new Get(
            normalizationContext: ['groups' => ['transaction:read']],
            security: "is_granted('ROLE_SUPPORT') or (is_granted('ROLE_CUSTOMER') and object.getAccount().getCustomer().getUser() == user)"
        ),
    ],
    normalizationContext: ['groups' => ['transaction:read']],
    denormalizationContext: ['groups' => ['transaction:write']]
)]
class Transaction
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'transaction_id', type: Types::INTEGER)]
    #[Groups(['transaction:read', 'transaction:list', 'transfer:read', 'audit_log:read'])]
    private ?int $transactionId = null;

    #[ORM\ManyToOne(targetEntity: Account::class, inversedBy: 'transactions')]
    #[ORM\JoinColumn(name: 'account_id', referencedColumnName: 'account_id', nullable: false)]
    #[Assert\NotNull(message: 'Account is required.')]
    #[Groups(['transaction:read', 'transaction:list', 'transaction:write'])]
    private ?Account $account = null;

    #[ORM\ManyToOne(targetEntity: TransactionType::class, inversedBy: 'transactions')]
    #[ORM\JoinColumn(name: 'transaction_type_id', referencedColumnName: 'transaction_type_id', nullable: false)]
    #[Assert\NotNull(message: 'Transaction type is required.')]
    #[Groups(['transaction:read', 'transaction:list', 'transaction:write'])]
    private ?TransactionType $transactionType = null;

    #[ORM\Column(name: 'amount', type: Types::DECIMAL, precision: 15, scale: 2)]
    #[Assert\NotNull(message: 'Amount is required.')]
    #[Assert\Positive(message: 'Amount must be strictly positive.')]
    #[Groups(['transaction:read', 'transaction:list', 'transaction:write', 'transfer:read'])]
    private string $amount = '0.00';

    #[ORM\Column(name: 'currency', type: Types::STRING, length: 3, options: ['default' => 'EUR'])]
    #[Assert\Length(exactly: 3, exactMessage: 'Currency must be an ISO 4217 code of exactly {{ limit }} characters.')]
    #[Groups(['transaction:read', 'transaction:list', 'transaction:write'])]
    private string $currency = 'EUR';

    #[ORM\Column(name: 'transaction_date', type: Types::DATETIME_MUTABLE)]
    #[Groups(['transaction:read', 'transaction:list'])]
    private \DateTimeInterface $transactionDate;

    #[ORM\Column(name: 'description', type: Types::TEXT, nullable: true)]
    #[Groups(['transaction:read', 'transaction:list', 'transaction:write'])]
    private ?string $description = null;

    #[ORM\Column(
        name: 'status',
        type: Types::STRING,
        columnDefinition: "ENUM('pending','completed','failed','cancelled') DEFAULT 'completed'"
    )]
    #[Assert\Choice(
        choices: ['pending', 'completed', 'failed', 'cancelled'],
        message: "Status must be 'pending', 'completed', 'failed' or 'cancelled'."
    )]
    #[Groups(['transaction:read', 'transaction:list', 'transaction:write'])]
    private string $status = 'completed';

    #[ORM\OneToOne(targetEntity: Transfer::class, mappedBy: 'transaction')]
    #[Groups(['transaction:read'])]
    private ?Transfer $transfer = null;

    #[ORM\OneToMany(targetEntity: FraudAlert::class, mappedBy: 'transaction')]
    private Collection $fraudAlerts;

    #[ORM\OneToMany(targetEntity: AuditLog::class, mappedBy: 'transaction')]
    private Collection $auditLogs;

    public function __construct()
    {
        $this->transactionDate = new \DateTime();
        $this->fraudAlerts = new ArrayCollection();
        $this->auditLogs = new ArrayCollection();
    }

    public function getTransactionId(): ?int
    {
        return $this->transactionId;
    }

    public function getAccount(): ?Account
    {
        return $this->account;
    }

    public function setAccount(?Account $account): static
    {
        $this->account = $account;
        return $this;
    }

    public function getTransactionType(): ?TransactionType
    {
        return $this->transactionType;
    }

    public function setTransactionType(?TransactionType $transactionType): static
    {
        $this->transactionType = $transactionType;
        return $this;
    }

    public function getAmount(): string
    {
        return $this->amount;
    }

    public function setAmount(string $amount): static
    {
        $this->amount = $amount;
        return $this;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function setCurrency(string $currency): static
    {
        $this->currency = strtoupper($currency);
        return $this;
    }

    public function getTransactionDate(): \DateTimeInterface
    {
        return $this->transactionDate;
    }

    public function setTransactionDate(\DateTimeInterface $transactionDate): static
    {
        $this->transactionDate = $transactionDate;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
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

    public function getTransfer(): ?Transfer
    {
        return $this->transfer;
    }

    public function setTransfer(?Transfer $transfer): static
    {
        $this->transfer = $transfer;
        return $this;
    }

    public function getFraudAlerts(): Collection
    {
        return $this->fraudAlerts;
    }

    public function getAuditLogs(): Collection
    {
        return $this->auditLogs;
    }
}
