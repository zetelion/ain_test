<?php

namespace App\Command;

use App\Entity\Pitch;
use App\Service\PitchMatcherService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:match-pitch')]
class MatchPitchCommand extends Command
{
    public function __construct(private PitchMatcherService $matcher,  private array $investors) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('pitchId', InputArgument::REQUIRED);
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $pitchId = (int)$input->getArgument('pitchId');

        $pitch = new Pitch(
            $pitchId, // Dummy pitch, should get from DB
            'AIN Technical Task',
            'technology',
            120000,
            'London'
        );

        $matched = $this->matcher->match($pitch, $this->investors);

        foreach ($matched as $investor) {
            $output->writeln('Matched investor: '.$investor->getId().' '.$investor->getEmail());
        }

        return Command::SUCCESS;
    }
}