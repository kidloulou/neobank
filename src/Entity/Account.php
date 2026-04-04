<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Patch;
use App\Repository\AccountRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: AccountRepository::class)]
#[ORM\Table(name: 'accounts')]
#[UniqueEntity(fields: ['accountNumber'], message: 'This account number is already in use.')]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['account:list']],
            security: "is_granted('ROLE_SUPPORT')"
        ),
        new Post(
            normalizationContext: ['groups' => ['account:read']],
            denormalizationContext: ['groups' => ['account:write']],
            security: "is_granted('ROLE_ADMIN')"
        ),
        new Get(
            normalizationContext: ['groups' => ['account:read']],
            security: "is_granted('ROLE_SUPPORT') or (is_granted('ROLE_CUSTOMER') and object.getCustomer().getUser() == user)"
        ),
        new Patch(
            normalizationContext: ['groups' => ['account:read']],
            denormalizationContext: ['groups' => ['account:write']],
            security: "is_granted('ROLE_ADMIN')"
        ),
    ],
    normalizationContext: ['groups' => ['account:read']],
    denormalizationContext: ['groups' => ['account:write']]
)]
class Account
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'account_id', type: Types::INTEGER)]
    #[Groups(['account:read', 'account:list', 'transaction:read', 'transfer:read'])]
    private ?int $accountId = null;

    #[ORM\ManyToOne(targetEntity: Customer::class, inversedBy: 'accounts')]
    #[ORM\JoinColumn(name: 'customer_id', referencedColumnName: 'customer_id', nullable: false)]
    #[Assert\NotNull(message: 'Customer is required.')]
    #[Groups(['account:read', 'account:list', 'account:write'])]
    private ?Customer $customer = null;

    #[ORM\ManyToOne(targetEntity: AccountType::class, inversedBy: 'accounts')]
    #[ORM\JoinColumn(name: 'account_type_id', referencedColumnName: 'account_type_id', nullable: false)]
    #[Assert\NotNull(message: 'Account type is required.')]
    #[Groups(['account:read', 'account:list', 'account:write'])]
    private ?AccountType $accountType = null;

    #[ORM\Column(name: 'account_number', type: Types::STRING, length: 34, unique: true)]
    #[Assert\NotBlank(message: 'Account number is required.')]
    #[Assert\Length(max: 34, maxMessage: 'IBAN cannot exceed {{ limit }} characters.')]
    #[Groups(['account:read', 'account:list', 'account:write', 'transaction:read', 'transfer:read'])]
    private string $accountNumber = '';

    #[ORM\Column(name: 'balance', type: Types::DECIMAL, precision: 15, scale: 2, options: ['default' => '0.00'])]
    #[Groups(['account:read', 'account:list'])]
    private string $balance = '0.00';

    #[ORM\Column(name: 'currency', type: Types::STRING, length: 3, options: ['default' => 'EUR'])]
    #[Assert\Length(exactly: 3, exactMessage: 'Currency must be an ISO 4217 code of exactly {{ limit }} characters.')]
    #[Groups(['account:read', 'account:list', 'account:write'])]
    private string $currency = 'EUR';

    #[ORM\Column(
        name: 'status',
        type: Types::STRING,
        length: 10,
        columnDefinition: "ENUM('active','inactive','frozen') DEFAULT 'active'"
    )]
    #[Assert\Choice(
        choices: ['active', 'inactive', 'frozen'],
        message: "Status must be 'active', 'inactive' or 'frozen'."
    )]
    #[Groups(['account:read', 'account:list', 'account:write'])]
    private string $status = 'active';

    #[ORM\Column(name: 'opening_date', type: Types::DATETIME_MUTABLE)]
    #[Groups(['account:read', 'account:list'])]
    private \DateTimeInterface $openingDate;

    #[ORM\OneToMany(targetEntity: Transaction::class, mappedBy: 'account')]
    private Collection $transactions;

    #[ORM\OneToMany(targetEntity: Card::class, mappedBy: 'account')]
    private Collection $cards;

    #[ORM\OneToMany(targetEntity: Transfer::class, mappedBy: 'sourceAccount')]
    private Collection $outgoingTransfers;

    #[ORM\OneToMany(targetEntity: Transfer::class, mappedBy: 'destinationAccount')]
    private Collection $incomingTransfers;

    public function __construct()
    {
        $this->openingDate = new \DateTime();
        $this->transactions = new ArrayCollection();
        $this->cards = new ArrayCollection();
        $this->outgoingTransfers = new ArrayCollection();
        $this->incomingTransfers = new ArrayCollection();
    }

    public function getAccountId(): ?int
    {
        return $this->accountId;
    }

    public function getCustomer(): ?Customer
    {
        return $this->customer;
    }

    public function setCustomer(?Customer $customer): static
    {
        $this->customer = $customer;
        return $this;
    }

    public function getAccountType(): ?AccountType
    {
        return $this->accountType;
    }

    public function setAccountType(?AccountType $accountType): static
    {
        $this->accountType = $accountType;
        return $this;
    }

    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }

    public function setAccountNumber(string $accountNumber): static
    {
        $this->accountNumber = $accountNumber;
        return $this;
    }

    public function getBalance(): string
    {
        return $this->balance;
    }

    public function setBalance(string $balance): static
    {
        $this->balance = $balance;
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

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;
        return $this;
    }

    public function getOpeningDate(): \DateTimeInterface
    {
        return $this->openingDate;
    }

    public function setOpeningDate(\DateTimeInterface $openingDate): static
    {
        $this->openingDate = $openingDate;
        return $this;
    }

    public function getTransactions(): Collection
    {
        return $this->transactions;
    }

    public function getCards(): Collection
    {
        return $this->cards;
    }

    public function getOutgoingTransfers(): Collection
    {
        return $this->outgoingTransfers;
    }

    public function getIncomingTransfers(): Collection
    {
        return $this->incomingTransfers;
    }
}
