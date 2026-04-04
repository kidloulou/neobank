<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\TransactionTypeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: TransactionTypeRepository::class)]
#[ORM\Table(name: 'transaction_types')]
#[ApiResource(
    operations: [
        new GetCollection(normalizationContext: ['groups' => ['transaction_type:list']]),
        new Get(normalizationContext: ['groups' => ['transaction_type:read']]),
    ]
)]
class TransactionType
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'transaction_type_id', type: Types::INTEGER)]
    #[Groups(['transaction_type:read', 'transaction_type:list', 'transaction:read'])]
    private ?int $transactionTypeId = null;

    #[ORM\Column(name: 'code', type: Types::STRING, length: 20, unique: true)]
    #[Groups(['transaction_type:read', 'transaction_type:list', 'transaction:read'])]
    private string $code = '';

    #[ORM\Column(name: 'label', type: Types::STRING, length: 100)]
    #[Groups(['transaction_type:read', 'transaction_type:list', 'transaction:read'])]
    private string $label = '';

    #[ORM\Column(
        name: 'category',
        type: Types::STRING,
        columnDefinition: "ENUM('deposit','withdrawal','transfer','payment') NOT NULL"
    )]
    #[Groups(['transaction_type:read', 'transaction_type:list', 'transaction:read'])]
    private string $category = '';

    #[ORM\OneToMany(targetEntity: Transaction::class, mappedBy: 'transactionType')]
    private Collection $transactions;

    public function __construct()
    {
        $this->transactions = new ArrayCollection();
    }

    public function getTransactionTypeId(): ?int
    {
        return $this->transactionTypeId;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function setCode(string $code): static
    {
        $this->code = $code;
        return $this;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function setLabel(string $label): static
    {
        $this->label = $label;
        return $this;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function setCategory(string $category): static
    {
        $this->category = $category;
        return $this;
    }

    public function getTransactions(): Collection
    {
        return $this->transactions;
    }
}
