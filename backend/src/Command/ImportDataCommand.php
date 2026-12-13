<?php

namespace App\Command;

use App\Entity\Chronicle;
use App\Entity\Era;
use App\Entity\Event;
use App\Entity\EventGame;
use App\Entity\EventSource;
use App\Entity\Game;
use App\Entity\Source;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Charge data/chronicles.json, data/games.json, data/events.json et data/sources.json en base.
 * Remplace tout le contenu existant.
 */
#[AsCommand(name: 'app:import-data', description: 'Importe la chronique depuis les fichiers JSON du dossier data/')]
final class ImportDataCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        #[Autowire('%kernel.project_dir%/data')]
        private readonly string $defaultDir,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('dir', null, InputOption::VALUE_REQUIRED, 'Dossier contenant les fichiers JSON', $this->defaultDir)
            ->addOption('if-empty', null, InputOption::VALUE_NONE, 'Ne rien faire si la base contient déjà des événements');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        if ($input->getOption('if-empty') && $this->em->getRepository(Event::class)->count([]) > 0) {
            $io->writeln('Base déjà remplie, import ignoré.');

            return Command::SUCCESS;
        }

        $dir = rtrim($input->getOption('dir'), '/\\');
        $gamesData = $this->readJson("$dir/games.json");
        $chroniclesData = $this->readJson("$dir/chronicles.json");
        $eventsData = $this->readJson("$dir/events.json");
        $sourcesData = $this->readJson("$dir/sources.json");

        $this->em->wrapInTransaction(function () use ($chroniclesData, $gamesData, $eventsData, $sourcesData): void {
            foreach ([EventGame::class, EventSource::class, Event::class, Era::class, Chronicle::class, Game::class, Source::class] as $class) {
                $this->em->createQuery("DELETE FROM $class x")->execute();
            }

            $chronicles = [];
            foreach (array_values($chroniclesData) as $i => $c) {
                $chronicles[$c['id']] = (new Chronicle($c['id']))
                    ->setPosition($i)
                    ->setName($c['name'])
                    ->setTitle($c['title'])
                    ->setPeriod($c['period'])
                    ->setSummary($c['summary'])
                    ->setPublished($c['published'] ?? false);
                $this->em->persist($chronicles[$c['id']]);
            }

            $games = [];
            foreach (array_values($gamesData) as $i => $g) {
                $games[$g['id']] = (new Game($g['id']))
                    ->setPosition($i)
                    ->setName($g['name'])
                    ->setShort($g['short'])
                    ->setPlatform($g['platform'])
                    ->setYears($g['years'])
                    ->setColor($g['color'])
                    ->setSummary($g['summary'])
                    ->setSources($g['sources'] ?? []);
                $this->em->persist($games[$g['id']]);
            }

            $sources = [];
            $i = 0;
            foreach ($sourcesData as $id => $s) {
                $sources[$id] = (new Source($id))->setPosition($i++)->setLabel($s['label'])->setUrl($s['url']);
                $this->em->persist($sources[$id]);
            }

            $eras = [];
            foreach (array_values($eventsData['eras']) as $i => $e) {
                $chronicle = $chronicles[$e['chronicle'] ?? ''] ?? throw new \RuntimeException("Époque {$e['id']} : chronique inconnue « ".($e['chronicle'] ?? '')." »");
                $eras[$e['id']] = (new Era($e['id'], $chronicle))->setPosition($i)->setName($e['name'])->setSummary($e['summary']);
                $this->em->persist($eras[$e['id']]);
            }

            foreach ($eventsData['events'] as $e) {
                $event = (new Event($e['id'], $eras[$e['era']] ?? throw new \RuntimeException("Événement {$e['id']} : époque inconnue « {$e['era']} »")))
                    ->setSortOrder($e['order'])
                    ->setTitle($e['title'])
                    ->setSummary($e['summary'])
                    ->setCharacters($e['characters'] ?? [])
                    ->setNote($e['note'] ?? null)
                    ->setGames(array_map(
                        fn (string $id) => $games[$id] ?? throw new \RuntimeException("Événement {$e['id']} : jeu inconnu « $id »"),
                        $e['games'],
                    ))
                    ->setSources(array_map(
                        fn (string $id) => $sources[$id] ?? throw new \RuntimeException("Événement {$e['id']} : source inconnue « $id »"),
                        $e['sources'],
                    ));
                $this->em->persist($event);
            }
        });

        $io->success(sprintf(
            '%d chroniques, %d jeux, %d époques, %d événements et %d sources importés.',
            count($chroniclesData), count($gamesData), count($eventsData['eras']), count($eventsData['events']), count($sourcesData),
        ));

        return Command::SUCCESS;
    }

    /** @return array<mixed> */
    private function readJson(string $path): array
    {
        if (!is_file($path)) {
            throw new \RuntimeException("Fichier introuvable : $path");
        }

        return json_decode(file_get_contents($path), true, flags: \JSON_THROW_ON_ERROR);
    }
}
