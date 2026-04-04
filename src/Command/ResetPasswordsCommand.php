<?php

declare(strict_types=1);

namespace App\Command;

use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:reset-passwords',
    description: 'Resets user passwords (dump contains fake hashes).'
)]
final class ResetPasswordsCommand extends Command
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly UserPasswordHasherInterface $passwordHasher,
        private readonly EntityManagerInterface $entityManager,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Password Reset');

        $users = $this->userRepository->findAll();

        if (empty($users)) {
            $io->error('No users found in the database.');
            return Command::FAILURE;
        }

        $defaultPasswords = [
            'admin'   => 'Admin1234!',
            'support' => 'Support1234!',
        ];

        $rows = [];

        foreach ($users as $user) {
            $plainPassword  = $defaultPasswords[$user->getRole()] ?? 'Password1234!';
            $hashedPassword = $this->passwordHasher->hashPassword($user, $plainPassword);
            $user->setPasswordHash($hashedPassword);
            $this->entityManager->persist($user);

            $rows[] = [
                $user->getUsername(),
                $user->getRole(),
                $plainPassword,
            ];
        }

        $this->entityManager->flush();

        $io->table(['Username', 'Role', 'Password'], $rows);
        $io->success(sprintf('%d passwords reset successfully.', count($users)));

        return Command::SUCCESS;
    }
}
