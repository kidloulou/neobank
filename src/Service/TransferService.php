<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Account;
use App\Entity\Transaction;
use App\Entity\Transfer;
use App\Entity\User;
use App\Exception\InsufficientBalanceException;
use App\Exception\InvalidTransferException;
use App\Repository\TransactionTypeRepository;
use Doctrine\ORM\EntityManagerInterface;

final class TransferService
{
    private const TRANSFER_TYPE_CODE = 'TRANS_INT';

    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly TransactionTypeRepository $transactionTypeRepository,
        private readonly FraudAlertService $fraudAlertService,
        private readonly AuditService $auditService,
    ) {}

    public function execute(
        Account $sourceAccount,
        Account $destinationAccount,
        string $amount,
        ?string $description = null,
        ?string $reference = null,
        ?User $authenticatedUser = null,
    ): Transfer {
        $this->validateTransfer($sourceAccount, $destinationAccount, $amount);

        return $this->entityManager->wrapInTransaction(function () use (
            $sourceAccount,
            $destinationAccount,
            $amount,
            $description,
            $reference,
            $authenticatedUser,
        ): Transfer {
            $newSourceBalance = bcsub($sourceAccount->getBalance(), $amount, 2);
            $sourceAccount->setBalance($newSourceBalance);
            $this->entityManager->persist($sourceAccount);

            $newDestinationBalance = bcadd($destinationAccount->getBalance(), $amount, 2);
            $destinationAccount->setBalance($newDestinationBalance);
            $this->entityManager->persist($destinationAccount);

            $transactionType = $this->transactionTypeRepository->findByCode(self::TRANSFER_TYPE_CODE);

            if ($transactionType === null) {
                throw new \RuntimeException(
                    sprintf('Transaction type "%s" not found in database.', self::TRANSFER_TYPE_CODE)
                );
            }

            $transaction = new Transaction();
            $transaction->setAccount($sourceAccount);
            $transaction->setTransactionType($transactionType);
            $transaction->setAmount($amount);
            $transaction->setCurrency($sourceAccount->getCurrency());
            $transaction->setTransactionDate(new \DateTime());
            $transaction->setDescription($description ?? sprintf(
                'Transfer to %s',
                $destinationAccount->getAccountNumber()
            ));
            $transaction->setStatus('completed');
            $this->entityManager->persist($transaction);

            $transfer = new Transfer();
            $transfer->setTransaction($transaction);
            $transfer->setSourceAccount($sourceAccount);
            $transfer->setDestinationAccount($destinationAccount);
            $transfer->setReference($reference);
            $this->entityManager->persist($transfer);

            $fraudAlert = $this->fraudAlertService->createIfNeeded($transaction);

            $this->auditService->log(
                user:        $authenticatedUser,
                action:      'TRANSFER_CREATED',
                recordTable: 'transfers',
                recordId:    null,
                transaction: $transaction,
                alert:       $fraudAlert,
            );

            $this->entityManager->flush();

            return $transfer;
        });
    }

    private function validateTransfer(
        Account $sourceAccount,
        Account $destinationAccount,
        string $amount,
    ): void {
        if ($sourceAccount->getAccountId() === $destinationAccount->getAccountId()) {
            throw new InvalidTransferException(
                'Source and destination accounts must be different.'
            );
        }

        if (bccomp($amount, '0', 2) <= 0) {
            throw new InvalidTransferException(
                'Transfer amount must be strictly positive.'
            );
        }

        if ($sourceAccount->getStatus() !== 'active') {
            throw new InvalidTransferException(sprintf(
                'Source account %s is not active (status: %s).',
                $sourceAccount->getAccountNumber(),
                $sourceAccount->getStatus()
            ));
        }

        if ($destinationAccount->getStatus() !== 'active') {
            throw new InvalidTransferException(sprintf(
                'Destination account %s is not active (status: %s).',
                $destinationAccount->getAccountNumber(),
                $destinationAccount->getStatus()
            ));
        }

        if (bccomp($sourceAccount->getBalance(), $amount, 2) < 0) {
            throw new InsufficientBalanceException(
                $sourceAccount->getAccountNumber(),
                $sourceAccount->getBalance(),
                $amount
            );
        }
    }
}
