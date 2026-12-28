<?php

namespace App\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mailer\Envelope;

#[AsCommand(
    name: 'app:mail:test',
    description: 'Send a test email using Gmail'
)]
class TestEmailCommand extends Command
{
    public function __construct(
        private MailerInterface $mailer,
        #[\Symfony\Component\DependencyInjection\Attribute\Autowire('%env(MAILER_FROM)%')]
        private string $fromEmail
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument(
            'recipient',
            InputArgument::REQUIRED,
            'Recipient email address'
        );
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $io = new SymfonyStyle($input, $output);
        $recipient = $input->getArgument('recipient');

        if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            $io->error('Invalid recipient email address.');
            return Command::FAILURE;
        }

        try {
           $email = (new Email())
    ->from($this->fromEmail)
    ->to($recipient)
    ->subject('IT Monitor Hub - Test email')
    ->text('This is a test email from Symfony.');

$envelope = new Envelope(
    new \Symfony\Component\Mime\Address($this->fromEmail),
    [new \Symfony\Component\Mime\Address($recipient)]
);

try {
    $this->mailer->send($email, $envelope);

    $io->success('Gmail transport accepted the message.');

    return Command::SUCCESS;
} catch (\Throwable $e) {
    $io->error($e->getMessage());

    return Command::FAILURE;
}
        } catch (\Throwable $exception) {
            $io->error('Email sending failed: ' . $exception->getMessage());

            return Command::FAILURE;
        }
    }
}