<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Account;
use App\Entity\Customer;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Account>
 */
class AccountRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Account::class);
    }

    /**
     * Retourne tous les comptes d'un client donné.
     *
     * @return Account[]
     */
    public function findByCustomer(Customer $customer): array
    {
        return $this->createQueryBuilder('a')
            ->where('a.customer = :customer')
            ->setParameter('customer', $customer)
            ->orderBy('a.openingDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Trouve un compte par son numéro IBAN.
     */
    public function findByAccountNumber(string $accountNumber): ?Account
    {
        return $this->findOneBy(['accountNumber' => $accountNumber]);
    }
}
