<?php

declare(strict_types=1);

namespace App\Exception;

final class InsufficientBalanceException extends \DomainException
{
    public function __construct(string $accountNumber, string $balance, string $amount)
    {
        parent::__construct(sprintf(
            'Insufficient balance on account %s: available balance %s€, requested amount %s€.',
            $accountNumber,
            $balance,
            $amount
        ));
    }
}
