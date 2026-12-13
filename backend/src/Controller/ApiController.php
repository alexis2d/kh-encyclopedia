<?php

namespace App\Controller;

use App\Entity\Chronicle;
use App\Entity\Era;
use App\Entity\Event;
use App\Entity\Game;
use App\Entity\Source;
use App\Repository\ChronicleRepository;
use App\Repository\EraRepository;
use App\Repository\EventRepository;
use App\Repository\GameRepository;
use App\Repository\SourceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * API en lecture seule. Les événements, jeux, époques et sources gardent le format
 * des fichiers data/*.json.
 */
#[Route('/api', name: 'api_', methods: ['GET'], format: 'json')]
final class ApiController extends AbstractController
{
    /** Toutes les chroniques dans l'ordre de l'histoire, avec leurs compteurs : pour l'accueil. */
    #[Route('/chronicles', name: 'chronicles')]
    public function chronicles(ChronicleRepository $chronicles, GameRepository $games): JsonResponse
    {
        $counts = $chronicles->countsByChronicle();
        $gameIds = $chronicles->gameIdsByChronicle();

        return $this->json([
            'chronicles' => array_map(fn (Chronicle $c) => $this->chronicle($c) + [
                'stats' => [
                    'eras' => $counts[$c->getId()]['eras'] ?? 0,
                    'events' => $counts[$c->getId()]['events'] ?? 0,
                ],
                'games' => $gameIds[$c->getId()] ?? [],
            ], $chronicles->findBy([], ['position' => 'ASC'])),
            'games' => array_map($this->game(...), $games->findBy([], ['position' => 'ASC'])),
        ]);
    }

    /** Une chronique publiée et tout ce qu'il faut pour l'afficher. */
    #[Route('/chronicles/{id}', name: 'chronicle')]
    public function chronicleDetail(
        string $id,
        ChronicleRepository $chronicles,
        EraRepository $eras,
        EventRepository $events,
    ): JsonResponse {
        $chronicle = $chronicles->find($id);
        if (!$chronicle?->isPublished()) {
            throw $this->createNotFoundException("Chronique inconnue : $id");
        }

        $list = $events->findChronological($chronicle);

        // Seuls les jeux et sources présents dans cette chronique, dans leur ordre d'affichage.
        $games = $sources = [];
        foreach ($list as $e) {
            foreach ($e->getGames() as $g) {
                $games[$g->getId()] = $g;
            }
            foreach ($e->getSources() as $s) {
                $sources[$s->getId()] = $s;
            }
        }
        usort($games, fn (Game $a, Game $b) => $a->getPosition() <=> $b->getPosition());
        usort($sources, fn (Source $a, Source $b) => $a->getPosition() <=> $b->getPosition());

        return $this->json([
            'chronicle' => $this->chronicle($chronicle),
            'games' => array_map($this->game(...), $games),
            'eras' => array_map($this->era(...), $eras->findBy(['chronicle' => $chronicle], ['position' => 'ASC'])),
            'events' => array_map($this->event(...), $list),
            'sources' => array_map($this->source(...), $sources),
        ]);
    }

    #[Route('/games', name: 'games')]
    public function games(GameRepository $games): JsonResponse
    {
        return $this->json(array_map($this->game(...), $games->findBy([], ['position' => 'ASC'])));
    }

    #[Route('/eras', name: 'eras')]
    public function eras(EraRepository $eras): JsonResponse
    {
        return $this->json(array_map($this->era(...), $eras->findBy([], ['position' => 'ASC'])));
    }

    #[Route('/events', name: 'events')]
    public function events(EventRepository $events): JsonResponse
    {
        return $this->json(array_map($this->event(...), $events->findChronological()));
    }

    #[Route('/sources', name: 'sources')]
    public function sources(SourceRepository $sources): JsonResponse
    {
        return $this->json(array_map($this->source(...), $sources->findBy([], ['position' => 'ASC'])));
    }

    private function chronicle(Chronicle $c): array
    {
        return [
            'id' => $c->getId(),
            'name' => $c->getName(),
            'title' => $c->getTitle(),
            'period' => $c->getPeriod(),
            'summary' => $c->getSummary(),
            'published' => $c->isPublished(),
        ];
    }

    private function game(Game $g): array
    {
        return [
            'id' => $g->getId(),
            'name' => $g->getName(),
            'short' => $g->getShort(),
            'platform' => $g->getPlatform(),
            'years' => $g->getYears(),
            'color' => $g->getColor(),
            'summary' => $g->getSummary(),
            'sources' => $g->getSources(),
        ];
    }

    private function era(Era $e): array
    {
        return [
            'id' => $e->getId(),
            'chronicle' => $e->getChronicle()->getId(),
            'name' => $e->getName(),
            'summary' => $e->getSummary(),
        ];
    }

    private function event(Event $e): array
    {
        return [
            'id' => $e->getId(),
            'order' => $e->getSortOrder(),
            'era' => $e->getEra()->getId(),
            'title' => $e->getTitle(),
            'summary' => $e->getSummary(),
            'games' => array_map(fn (Game $g) => $g->getId(), $e->getGames()),
            'characters' => $e->getCharacters(),
            'sources' => array_map(fn (Source $s) => $s->getId(), $e->getSources()),
            'note' => $e->getNote(),
        ];
    }

    private function source(Source $s): array
    {
        return [
            'id' => $s->getId(),
            'label' => $s->getLabel(),
            'url' => $s->getUrl(),
        ];
    }
}
