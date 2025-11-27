<?php

namespace App\Command;

use App\Service\Upload\CleanupService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'uploads:cleanup',
    description: 'Cleanup incomplete uploads + expired stored files'
)]
class CleanupUploadsCommand extends Command
{
    public function __construct(private CleanupService $cleanup)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $output->writeln('<info>Cleaning up incomplete uploads...</info>');
        $this->cleanup->cleanupIncompleteUploads();

        $output->writeln('<info>Cleaning up expired stored files...</info>');
        $this->cleanup->cleanupOldFiles();

        $output->writeln('<info>Cleanup complete.</info>');
        return Command::SUCCESS;
    }
}
