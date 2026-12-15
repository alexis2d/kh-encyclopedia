<?php

namespace App\Controller;

use App\Api\ApiNormalizer;
use App\Api\EventPosition;
use App\Api\EventReferences;
use App\Entity\Chronicle;
use App\Repository\ChronicleRepository;
use App\Repository\EraRepository;
use App\Repository\EventRepository;
use App\Repository\GameRepository;
use App\Repository\SourceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api', name: 'api_', methods: ['GET'], format: 'json')]
final class ApiController extends AbstractController
{
    public function __construct(
        private readonly ApiNormalizer $normalizer,
    ) {
    }

    #[Route('/chronicles', name: 'chronicles')]
    public function chronicles(ChronicleRepository $chronicles, GameRepository $games): JsonResponse
    {
        $counts = $chronicles->countsByChronicle();
        $gameIds = $chronicles->gameIdsByChronicle();

        return $this->json([
            'chronicles' => array_map(fn (Chronicle $c) => $this->normalizer->chronicleSummary(
                $c,
                $counts[$c->getId()] ?? ['eras' => 0, 'events' => 0],
                $gameIds[$c->getId()] ?? [],
            ), $chronicles->findBy([], ['position' => 'ASC'])),
            'games' => array_map($this->normalizer->game(...), $games->findBy([], ['position' => 'ASC'])),
        ]);
    }

    #[Route('/chronicles/{id}', name: 'chronicle')]
    public function chronicleDetail(
        string $id,
        ChronicleRepository $chronicles,
        EraRepository $eras,
        EventRepository $events,
        EventReferences $references,
    ): JsonResponse {
        $chronicle = $chronicles->find($id);
        if (!$chronicle?->isPublished()) {
            throw $this->createNotFoundException('Chronique inconnue.');
        }

        $list = $events->findChronological($chronicle);

        return $this->json([
            'chronicle' => $this->normalizer->chronicle($chronicle),
            'games' => array_map($this->normalizer->game(...), $references->games($list)),
            'eras' => array_map($this->normalizer->era(...), $eras->findBy(['chronicle' => $chronicle], ['position' => 'ASC'])),
            'events' => array_map($this->normalizer->event(...), $list),
            'sources' => array_map($this->normalizer->source(...), $references->sources($list)),
        ]);
    }

    #[Route('/chronicles/{id}/events/{eventId}', name: 'chronicle_event')]
    public function chronicleEvent(
        string $id,
        string $eventId,
        ChronicleRepository $chronicles,
        EventRepository $events,
    ): JsonResponse {
        $chronicle = $chronicles->find($id);
        $position = $chronicle?->isPublished() ? EventPosition::find($events->findChronological($chronicle), $eventId) : null;
        if (null === $position) {
            throw $this->createNotFoundException('Événement inconnu.');
        }

        return $this->json($this->normalizer->eventPage($chronicle, $position));
    }

    #[Route('/games', name: 'games')]
    public function games(GameRepository $games): JsonResponse
    {
        return $this->json(array_map($this->normalizer->game(...), $games->findBy([], ['position' => 'ASC'])));
    }

    #[Route('/eras', name: 'eras')]
    public function eras(EraRepository $eras): JsonResponse
    {
        return $this->json(array_map($this->normalizer->era(...), $eras->findBy([], ['position' => 'ASC'])));
    }

    #[Route('/events', name: 'events')]
    public function events(EventRepository $events): JsonResponse
    {
        return $this->json(array_map($this->normalizer->event(...), $events->findChronological()));
    }

    #[Route('/sources', name: 'sources')]
    public function sources(SourceRepository $sources): JsonResponse
    {
        return $this->json(array_map($this->normalizer->source(...), $sources->findBy([], ['position' => 'ASC'])));
    }
}
