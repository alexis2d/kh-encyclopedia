<?php

namespace App\Command;

use App\Import\DataImporter;
use App\Import\JsonDataReader;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[AsCommand(name: 'app:import-data', description: 'Remplace le contenu de la base par les fichiers JSON du dossier data/')]
final class ImportDataCommand extends Command
{
    public function __construct(
        private readonly JsonDataReader $reader,
        private readonly DataImporter $importer,
        #[Autowire('%kernel.project_dir%/data')]
        private readonly string $defaultDir,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('dir', null, InputOption::VALUE_REQUIRED, 'Dossier contenant les fichiers JSON', $this->defaultDir)
            ->addOption('if-empty', null, InputOption::VALUE_NONE, 'Ne rien faire si la base contient déjà des événements')
            ->addOption('force', null, InputOption::VALUE_NONE, 'Écraser une base déjà remplie, y compris les modifications faites dans l\'admin');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        if (!$input->getOption('force') && !$this->importer->isDatabaseEmpty()) {
            if ($input->getOption('if-empty')) {
                $io->writeln('Base déjà remplie, import ignoré.');

                return Command::SUCCESS;
            }

            $io->error('La base contient déjà des données, peut-être modifiées dans l\'admin. Relancez avec --force pour les remplacer par les fichiers JSON.');

            return Command::FAILURE;
        }

        $data = $this->reader->read($input->getOption('dir'));
        $this->importer->import($data);

        $io->success(\sprintf(
            '%d chroniques, %d jeux, %d époques, %d événements et %d sources importés.',
            \count($data->chronicles), \count($data->games), \count($data->eras), \count($data->events), \count($data->sources),
        ));

        return Command::SUCCESS;
    }
}
