<?php

declare(strict_types=1);

namespace App\Controller;

use App\Entity\Account;
use App\Entity\User;
use App\Exception\InsufficientBalanceException;
use App\Exception\InvalidTransferException;
use App\Repository\AccountRepository;
use App\Service\TransferService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/api/transfers', name: 'transfer_')]
final class TransferController extends AbstractController
{
    public function __construct(
        private readonly TransferService $transferService,
        private readonly AccountRepository $accountRepository,
    ) {}

    #[Route('', name: 'create', methods: ['POST'])]
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    public function create(
        Request $request,
        #[CurrentUser] User $authenticatedUser,
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!is_array($data)) {
            return $this->jsonError('Request body must be valid JSON.', Response::HTTP_BAD_REQUEST);
        }

        $validationError = $this->validateRequestData($data);
        if ($validationError !== null) {
            return $this->jsonError($validationError, Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $sourceAccountId      = (int) $data['sourceAccountId'];
        $destinationAccountId = (int) $data['destinationAccountId'];
        $amount               = (string) $data['amount'];
        $description          = isset($data['description']) ? (string) $data['description'] : null;
        $reference            = isset($data['reference']) ? (string) $data['reference'] : null;

        $sourceAccount = $this->accountRepository->find($sourceAccountId);
        if ($sourceAccount === null) {
            return $this->jsonError(
                sprintf('Source account #%d not found.', $sourceAccountId),
                Response::HTTP_NOT_FOUND
            );
        }

        $destinationAccount = $this->accountRepository->find($destinationAccountId);
        if ($destinationAccount === null) {
            return $this->jsonError(
                sprintf('Destination account #%d not found.', $destinationAccountId),
                Response::HTTP_NOT_FOUND
            );
        }

        if (!$this->isGranted('ROLE_ADMIN') && !$this->isGranted('ROLE_SUPPORT')) {
            if ($sourceAccount->getCustomer() !== $authenticatedUser->getCustomer()) {
                return $this->jsonError(
                    'Access denied: you can only transfer from your own accounts.',
                    Response::HTTP_FORBIDDEN
                );
            }
        }

        try {
            $transfer = $this->transferService->execute(
                sourceAccount:      $sourceAccount,
                destinationAccount: $destinationAccount,
                amount:             $amount,
                description:        $description,
                reference:          $reference,
                authenticatedUser:  $authenticatedUser,
            );
        } catch (InsufficientBalanceException $exception) {
            return $this->jsonError($exception->getMessage(), Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (InvalidTransferException $exception) {
            return $this->jsonError($exception->getMessage(), Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (\RuntimeException $exception) {
            return $this->jsonError(
                'Internal error during transfer. Please try again.',
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }

        return $this->json([
            'transferId'         => $transfer->getTransferId(),
            'reference'          => $transfer->getReference(),
            'amount'             => $transfer->getTransaction()->getAmount(),
            'currency'           => $transfer->getTransaction()->getCurrency(),
            'description'        => $transfer->getTransaction()->getDescription(),
            'transactionDate'    => $transfer->getTransaction()->getTransactionDate()->format(\DateTimeInterface::ATOM),
            'sourceAccount'      => $this->serializeAccount($sourceAccount),
            'destinationAccount' => $this->serializeAccount($destinationAccount),
            'newSourceBalance'   => $sourceAccount->getBalance(),
            'fraudAlertCreated'  => $transfer->getTransaction()->getFraudAlerts()->count() > 0,
            'message'            => 'Transfer completed successfully.',
        ], Response::HTTP_CREATED);
    }

    private function validateRequestData(array $data): ?string
    {
        if (empty($data['sourceAccountId']) || !is_numeric($data['sourceAccountId'])) {
            return 'Field "sourceAccountId" is required and must be an integer.';
        }

        if (empty($data['destinationAccountId']) || !is_numeric($data['destinationAccountId'])) {
            return 'Field "destinationAccountId" is required and must be an integer.';
        }

        if (empty($data['amount'])) {
            return 'Field "amount" is required.';
        }

        if (!is_numeric($data['amount']) || (float) $data['amount'] <= 0) {
            return 'Field "amount" must be a strictly positive decimal number.';
        }

        return null;
    }

    private function serializeAccount(Account $account): array
    {
        return [
            'accountId'     => $account->getAccountId(),
            'accountNumber' => $account->getAccountNumber(),
            'balance'       => $account->getBalance(),
            'currency'      => $account->getCurrency(),
        ];
    }

    private function jsonError(string $message, int $statusCode): JsonResponse
    {
        return $this->json([
            'status'  => $statusCode,
            'message' => $message,
        ], $statusCode);
    }
}
