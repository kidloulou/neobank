<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Patch;
use App\Repository\CustomerRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CustomerRepository::class)]
#[ORM\Table(name: 'customers')]
#[UniqueEntity(fields: ['email'], message: 'This email address is already in use.')]
#[ApiResource(
    operations: [
        new GetCollection(
            normalizationContext: ['groups' => ['customer:list']]
        ),
        new Post(
            normalizationContext: ['groups' => ['customer:read']],
            denormalizationContext: ['groups' => ['customer:write']],
            security: "is_granted('ROLE_ADMIN')"
        ),
        new Get(
            normalizationContext: ['groups' => ['customer:read']],
            security: "is_granted('ROLE_ADMIN') or (is_granted('ROLE_CUSTOMER') and object.getUser() == user)"
        ),
        new Patch(
            normalizationContext: ['groups' => ['customer:read']],
            denormalizationContext: ['groups' => ['customer:write']],
            security: "is_granted('ROLE_ADMIN')"
        ),
    ],
    normalizationContext: ['groups' => ['customer:read']],
    denormalizationContext: ['groups' => ['customer:write']]
)]
class Customer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(name: 'customer_id', type: Types::INTEGER)]
    #[Groups(['customer:read', 'customer:list', 'account:read', 'user:read'])]
    private ?int $customerId = null;

    #[ORM\Column(name: 'first_name', type: Types::STRING, length: 100)]
    #[Assert\NotBlank(message: 'First name is required.')]
    #[Assert\Length(max: 100, maxMessage: 'First name cannot exceed {{ limit }} characters.')]
    #[Groups(['customer:read', 'customer:list', 'customer:write', 'account:read'])]
    private string $firstName = '';

    #[ORM\Column(name: 'last_name', type: Types::STRING, length: 100)]
    #[Assert\NotBlank(message: 'Last name is required.')]
    #[Assert\Length(max: 100, maxMessage: 'Last name cannot exceed {{ limit }} characters.')]
    #[Groups(['customer:read', 'customer:list', 'customer:write', 'account:read'])]
    private string $lastName = '';

    #[ORM\Column(name: 'email', type: Types::STRING, length: 255, unique: true)]
    #[Assert\NotBlank(message: 'Email is required.')]
    #[Assert\Email(message: "The email address '{{ value }}' is not valid.")]
    #[Groups(['customer:read', 'customer:list', 'customer:write'])]
    private string $email = '';

    #[ORM\Column(name: 'phone', type: Types::STRING, length: 20, nullable: true)]
    #[Assert\Length(max: 20, maxMessage: 'Phone number cannot exceed {{ limit }} characters.')]
    #[Groups(['customer:read', 'customer:write'])]
    private ?string $phone = null;

    #[ORM\Column(name: 'birth_date', type: Types::DATE_MUTABLE, nullable: true)]
    #[Groups(['customer:read', 'customer:write'])]
    private ?\DateTimeInterface $birthDate = null;

    #[ORM\Column(name: 'registration_date', type: Types::DATETIME_MUTABLE)]
    #[Groups(['customer:read', 'customer:list'])]
    private \DateTimeInterface $registrationDate;

    #[ORM\OneToMany(targetEntity: Account::class, mappedBy: 'customer')]
    #[Groups(['customer:read'])]
    private Collection $accounts;

    #[ORM\OneToOne(targetEntity: User::class, mappedBy: 'customer')]
    private ?User $user = null;

    public function __construct()
    {
        $this->registrationDate = new \DateTime();
        $this->accounts = new ArrayCollection();
    }

    public function getCustomerId(): ?int
    {
        return $this->customerId;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;
        return $this;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;
        return $this;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;
        return $this;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function setPhone(?string $phone): static
    {
        $this->phone = $phone;
        return $this;
    }

    public function getBirthDate(): ?\DateTimeInterface
    {
        return $this->birthDate;
    }

    public function setBirthDate(?\DateTimeInterface $birthDate): static
    {
        $this->birthDate = $birthDate;
        return $this;
    }

    public function getRegistrationDate(): \DateTimeInterface
    {
        return $this->registrationDate;
    }

    public function setRegistrationDate(\DateTimeInterface $registrationDate): static
    {
        $this->registrationDate = $registrationDate;
        return $this;
    }

    public function getAccounts(): Collection
    {
        return $this->accounts;
    }

    public function addAccount(Account $account): static
    {
        if (!$this->accounts->contains($account)) {
            $this->accounts->add($account);
            $account->setCustomer($this);
        }
        return $this;
    }

    public function removeAccount(Account $account): static
    {
        $this->accounts->removeElement($account);
        return $this;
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
}
