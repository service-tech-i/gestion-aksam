<?php

namespace App\Command;

use App\Service\WebsiteMonitoringService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:websites:check',
    description: 'Vérifie les sites selon leurs horaires configurés'
)]
class CheckWebsitesCommand extends Command
{
    public function __construct(
        private WebsiteMonitoringService $monitoringService
    ) {
        parent::__construct();
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $total = $this->monitoringService->runDueChecks();

        $output->writeln(
            sprintf('%d test(s) effectué(s).', $total)
        );

        return Command::SUCCESS;
    }
}
