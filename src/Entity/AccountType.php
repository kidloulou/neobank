<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use App\Repository\AccountTypeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;

#[ORM\Entity(repositoryClass: AccountTypeRepository::class)]
#[ORM\Table(name: 'account_types')]
#[ApiResource(
    operations: [
        new GetCollection(normalizationContext: ['groups' => ['account_type:list']]),
        new Get(normalizationContext: ['groups' => ['account_type:read']]),
    ]
)]
class AccountType
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'account_type_id', type: Types::INTEGER)]
    #[Groups(['account_type:read', 'account_type:list', 'account:read'])]
    private ?int $accountTypeId = null;

    #[ORM\Column(name: 'type_code', type: Types::STRING, length: 20, unique: true)]
    #[Groups(['account_type:read', 'account_type:list', 'account:read'])]
    private string $typeCode = '';

    #[ORM\Column(name: 'wording', type: Types::STRING, length: 100)]
    #[Groups(['account_type:read', 'account_type:list', 'account:read'])]
    private string $wording = '';

    #[ORM\OneToMany(targetEntity: Account::class, mappedBy: 'accountType')]
    private Collection $accounts;

    public function __construct()
    {
        $this->accounts = new ArrayCollection();
    }

    public function getAccountTypeId(): ?int
    {
        return $this->accountTypeId;
    }

    public function getTypeCode(): string
    {
        return $this->typeCode;
    }

    public function setTypeCode(string $typeCode): static
    {
        $this->typeCode = $typeCode;
        return $this;
    }

    public function getWording(): string
    {
        return $this->wording;
    }

    public function setWording(string $wording): static
    {
        $this->wording = $wording;
        return $this;
    }

    public function getAccounts(): Collection
    {
        return $this->accounts;
    }
}
