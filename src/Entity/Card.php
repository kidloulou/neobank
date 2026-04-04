<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Patch;
use App\Repository\CardRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CardRepository::class)]
#[ORM\Table(name: 'cards')]
#[UniqueEntity(fields: ['cardNumber'], message: 'This card number is already in use.')]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['card:list']],
            security: "is_granted('ROLE_SUPPORT')"
        ),
        new Get(
            normalizationContext: ['groups' => ['card:read']],
            security: "is_granted('ROLE_SUPPORT') or (is_granted('ROLE_CUSTOMER') and object.getAccount().getCustomer().getUser() == user)"
        ),
        new Patch(
            normalizationContext: ['groups' => ['card:read']],
            denormalizationContext: ['groups' => ['card:write']],
            security: "is_granted('ROLE_ADMIN')"
        ),
    ],
    normalizationContext: ['groups' => ['card:read']]
)]
class Card
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'card_id', type: Types::INTEGER)]
    #[Groups(['card:read', 'card:list'])]
    private ?int $cardId = null;

    #[ORM\ManyToOne(targetEntity: Account::class, inversedBy: 'cards')]
    #[ORM\JoinColumn(name: 'account_id', referencedColumnName: 'account_id', nullable: false)]
    #[Assert\NotNull(message: 'Account is required.')]
    #[Groups(['card:read', 'card:list'])]
    private ?Account $account = null;

    #[ORM\Column(name: 'card_number', type: Types::STRING, length: 16, unique: true)]
    #[Assert\NotBlank(message: 'Card number is required.')]
    #[Assert\Length(exactly: 16, exactMessage: 'Card number must contain exactly {{ limit }} digits.')]
    #[Groups(['card:read', 'card:list'])]
    private string $cardNumber = '';

    #[ORM\Column(
        name: 'card_type',
        type: Types::STRING,
        columnDefinition: "ENUM('debit','credit') DEFAULT 'debit'"
    )]
    #[Assert\Choice(choices: ['debit', 'credit'], message: "Type must be 'debit' or 'credit'.")]
    #[Groups(['card:read', 'card:list', 'card:write'])]
    private string $cardType = 'debit';

    #[ORM\Column(name: 'expiry_date', type: Types::DATE_MUTABLE)]
    #[Assert\NotNull(message: 'Expiry date is required.')]
    #[Groups(['card:read', 'card:list'])]
    private ?\DateTimeInterface $expiryDate = null;

    #[ORM\Column(
        name: 'status',
        type: Types::STRING,
        columnDefinition: "ENUM('active','inactive','blocked') DEFAULT 'active'"
    )]
    #[Assert\Choice(
        choices: ['active', 'inactive', 'blocked'],
        message: "Status must be 'active', 'inactive' or 'blocked'."
    )]
    #[Groups(['card:read', 'card:list', 'card:write'])]
    private string $status = 'active';

    #[ORM\Column(name: 'daily_limit', type: Types::DECIMAL, precision: 10, scale: 2, options: ['default' => '1000.00'])]
    #[Assert\Positive(message: 'Daily limit must be positive.')]
    #[Groups(['card:read', 'card:list', 'card:write'])]
    private string $dailyLimit = '1000.00';

    public function getCardId(): ?int
    {
        return $this->cardId;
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

    public function getCardNumber(): string
    {
        return $this->cardNumber;
    }

    public function setCardNumber(string $cardNumber): static
    {
        $this->cardNumber = $cardNumber;
        return $this;
    }

    public function getCardType(): string
    {
        return $this->cardType;
    }

    public function setCardType(string $cardType): static
    {
        $this->cardType = $cardType;
        return $this;
    }

    public function getExpiryDate(): ?\DateTimeInterface
    {
        return $this->expiryDate;
    }

    public function setExpiryDate(?\DateTimeInterface $expiryDate): static
    {
        $this->expiryDate = $expiryDate;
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

    public function getDailyLimit(): string
    {
        return $this->dailyLimit;
    }

    public function setDailyLimit(string $dailyLimit): static
    {
        $this->dailyLimit = $dailyLimit;
        return $this;
    }
}
