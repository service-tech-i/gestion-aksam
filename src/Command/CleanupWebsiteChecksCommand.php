<?php

namespace App\Command;

use App\Entity\WebsiteCheck;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:websites:cleanup',
    description: 'Supprime les anciens résultats de surveillance'
)]
class CleanupWebsiteChecksCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em
    ) {
        parent::__construct();
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $limit = new \DateTimeImmutable('-15 days');

        $deleted = $this->em->createQueryBuilder()
            ->delete(WebsiteCheck::class, 'c')
            ->where('c.checkedAt < :limit')
            ->setParameter('limit', $limit)
            ->getQuery()
            ->execute();

        $output->writeln(
            sprintf('%d ancien(s) résultat(s) supprimé(s).', $deleted)
        );

        return Command::SUCCESS;
    }
}
