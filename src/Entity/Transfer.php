<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use App\Repository\TransferRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TransferRepository::class)]
#[ORM\Table(name: 'transfers')]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['transfer:list']],
            security: "is_granted('ROLE_SUPPORT')"
        ),
        new Get(
            normalizationContext: ['groups' => ['transfer:read']],
            security: "is_granted('ROLE_SUPPORT') or (is_granted('ROLE_CUSTOMER') and (object.getSourceAccount().getCustomer().getUser() == user or object.getDestinationAccount().getCustomer().getUser() == user))"
        ),
    ],
    normalizationContext: ['groups' => ['transfer:read']],
    denormalizationContext: ['groups' => ['transfer:write']]
)]
class Transfer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'transfer_id', type: Types::INTEGER)]
    #[Groups(['transfer:read', 'transfer:list'])]
    private ?int $transferId = null;

    #[ORM\OneToOne(targetEntity: Transaction::class, inversedBy: 'transfer')]
    #[ORM\JoinColumn(name: 'transaction_id', referencedColumnName: 'transaction_id', nullable: false)]
    #[Groups(['transfer:read'])]
    private ?Transaction $transaction = null;

    #[ORM\ManyToOne(targetEntity: Account::class, inversedBy: 'outgoingTransfers')]
    #[ORM\JoinColumn(name: 'source_account_id', referencedColumnName: 'account_id', nullable: false)]
    #[Assert\NotNull(message: 'Source account is required.')]
    #[Groups(['transfer:read', 'transfer:list', 'transfer:write'])]
    private ?Account $sourceAccount = null;

    #[ORM\ManyToOne(targetEntity: Account::class, inversedBy: 'incomingTransfers')]
    #[ORM\JoinColumn(name: 'destination_account_id', referencedColumnName: 'account_id', nullable: false)]
    #[Assert\NotNull(message: 'Destination account is required.')]
    #[Groups(['transfer:read', 'transfer:list', 'transfer:write'])]
    private ?Account $destinationAccount = null;

    #[ORM\Column(name: 'reference', type: Types::STRING, length: 100, nullable: true)]
    #[Assert\Length(max: 100, maxMessage: 'Reference cannot exceed {{ limit }} characters.')]
    #[Groups(['transfer:read', 'transfer:list', 'transfer:write'])]
    private ?string $reference = null;

    public function getTransferId(): ?int
    {
        return $this->transferId;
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

    public function getSourceAccount(): ?Account
    {
        return $this->sourceAccount;
    }

    public function setSourceAccount(?Account $sourceAccount): static
    {
        $this->sourceAccount = $sourceAccount;
        return $this;
    }

    public function getDestinationAccount(): ?Account
    {
        return $this->destinationAccount;
    }

    public function setDestinationAccount(?Account $destinationAccount): static
    {
        $this->destinationAccount = $destinationAccount;
        return $this;
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(?string $reference): static
    {
        $this->reference = $reference;
        return $this;
    }
}
