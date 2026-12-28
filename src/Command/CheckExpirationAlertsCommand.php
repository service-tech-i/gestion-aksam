<?php

namespace App\Command;

use App\Service\ExpirationNotificationService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:alerts:check',
    description: 'Check expiration dates and generate notifications'
)]
class CheckExpirationAlertsCommand extends Command
{
    public function __construct(
        private ExpirationNotificationService $notificationService
    ) {
        parent::__construct();
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $io = new SymfonyStyle($input, $output);

        $created = $this->notificationService->checkExpirations();

        $io->success(sprintf(
            '%d notification(s) created.',
            $created
        ));

        return Command::SUCCESS;
    }
}