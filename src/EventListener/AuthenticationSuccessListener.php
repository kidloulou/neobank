<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Entity\User;
use App\Repository\UserRepository;
use Lexik\Bundle\JWTAuthenticationBundle\Event\AuthenticationSuccessEvent;

final class AuthenticationSuccessListener
{
    public function __construct(
        private readonly UserRepository $userRepository,
    ) {}

    public function onAuthenticationSuccess(AuthenticationSuccessEvent $event): void
    {
        $user = $event->getUser();

        if (!$user instanceof User) {
            return;
        }

        $this->userRepository->updateLastLogin($user);

        $responseData = $event->getData();
        $responseData['user'] = [
            'userId'     => $user->getUserId(),
            'username'   => $user->getUsername(),
            'role'       => $user->getRole(),
            'customerId' => $user->getCustomer()?->getCustomerId(),
            'firstName'  => $user->getCustomer()?->getFirstName(),
            'lastName'   => $user->getCustomer()?->getLastName(),
        ];

        $event->setData($responseData);
    }
}
