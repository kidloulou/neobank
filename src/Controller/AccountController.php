<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Account;
use App\Entity\User;
use App\Repository\AccountRepository;
use App\Repository\TransactionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/accounts', name: 'account_')]
final class AccountController extends AbstractController
{
    public function __construct(
        private readonly AccountRepository $accountRepository,
        private readonly TransactionRepository $transactionRepository,
    ) {}

    #[Route('/{id}/balance', name: 'balance', methods: ['GET'], requirements: ['id' => '\d+'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function balance(
        int $id,
        #[CurrentUser] User $authenticatedUser,
    ): JsonResponse {
        $account = $this->accountRepository->find($id);

        if ($account === null) {
            return $this->jsonError(
                sprintf('Account #%d not found.', $id),
                Response::HTTP_NOT_FOUND
            );
        }

        if (!$this->canAccessAccount($account, $authenticatedUser)) {
            return $this->jsonError(
                'Access denied: you can only view your own accounts.',
                Response::HTTP_FORBIDDEN
            );
        }

        return $this->json([
            'accountId'     => $account->getAccountId(),
            'accountNumber' => $account->getAccountNumber(),
            'balance'       => $account->getBalance(),
            'currency'      => $account->getCurrency(),
            'status'        => $account->getStatus(),
            'updatedAt'     => (new \DateTime())->format(\DateTimeInterface::ATOM),
        ]);
    }

    #[Route('/{id}/transactions', name: 'transactions', methods: ['GET'], requirements: ['id' => '\d+'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function transactions(
        int $id,
        Request $request,
        #[CurrentUser] User $authenticatedUser,
    ): JsonResponse {
        $account = $this->accountRepository->find($id);

        if ($account === null) {
            return $this->jsonError(
                sprintf('Account #%d not found.', $id),
                Response::HTTP_NOT_FOUND
            );
        }

        if (!$this->canAccessAccount($account, $authenticatedUser)) {
            return $this->jsonError(
                'Access denied: you can only view your own accounts.',
                Response::HTTP_FORBIDDEN
            );
        }

        $limit        = min((int) ($request->query->get('limit', '50')), 200);
        $transactions = $this->transactionRepository->findByAccount($account, $limit);

        $transactionsData = array_map(
            fn ($transaction) => [
                'transactionId'   => $transaction->getTransactionId(),
                'type'            => [
                    'code'     => $transaction->getTransactionType()->getCode(),
                    'label'    => $transaction->getTransactionType()->getLabel(),
                    'category' => $transaction->getTransactionType()->getCategory(),
                ],
                'amount'          => $transaction->getAmount(),
                'currency'        => $transaction->getCurrency(),
                'description'     => $transaction->getDescription(),
                'status'          => $transaction->getStatus(),
                'transactionDate' => $transaction->getTransactionDate()->format(\DateTimeInterface::ATOM),
                'isTransfer'      => $transaction->getTransfer() !== null,
            ],
            $transactions
        );

        return $this->json([
            'accountId'        => $account->getAccountId(),
            'accountNumber'    => $account->getAccountNumber(),
            'balance'          => $account->getBalance(),
            'currency'         => $account->getCurrency(),
            'transactionCount' => count($transactionsData),
            'transactions'     => $transactionsData,
        ]);
    }

    private function canAccessAccount(Account $account, User $authenticatedUser): bool
    {
        if ($this->isGranted('ROLE_ADMIN') || $this->isGranted('ROLE_SUPPORT')) {
            return true;
        }

        return $account->getCustomer() === $authenticatedUser->getCustomer();
    }

    private function jsonError(string $message, int $statusCode): JsonResponse
    {
        return $this->json([
            'status'  => $statusCode,
            'message' => $message,
        ], $statusCode);
    }
}
