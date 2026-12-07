<?php

namespace App\Controller;

use App\Entity\Era;
use App\Entity\Event;
use App\Entity\Game;
use App\Entity\Source;
use App\Repository\EraRepository;
use App\Repository\EventRepository;
use App\Repository\GameRepository;
use App\Repository\SourceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

/**
 * API en lecture seule. Les réponses reprennent le format des anciens fichiers data/*.json,
 * pour que le front n'ait qu'à changer l'URL de ses fetch.
 */
#[Route('/api', name: 'api_', methods: ['GET'], format: 'json')]
final class ApiController extends AbstractController
{
    #[Route('/games', name: 'games')]
    public function games(GameRepository $games): JsonResponse
    {
        return $this->json(array_map(fn (Game $g) => [
            'id' => $g->getId(),
            'name' => $g->getName(),
            'short' => $g->getShort(),
            'platform' => $g->getPlatform(),
            'years' => $g->getYears(),
            'color' => $g->getColor(),
            'summary' => $g->getSummary(),
            'sources' => $g->getSources(),
        ], $games->findBy([], ['position' => 'ASC'])));
    }

    #[Route('/eras', name: 'eras')]
    public function eras(EraRepository $eras): JsonResponse
    {
        return $this->json(array_map(fn (Era $e) => [
            'id' => $e->getId(),
            'name' => $e->getName(),
            'summary' => $e->getSummary(),
        ], $eras->findBy([], ['position' => 'ASC'])));
    }

    #[Route('/events', name: 'events')]
    public function events(EventRepository $events): JsonResponse
    {
        return $this->json(array_map(fn (Event $e) => [
            'id' => $e->getId(),
            'order' => $e->getSortOrder(),
            'era' => $e->getEra()->getId(),
            'title' => $e->getTitle(),
            'summary' => $e->getSummary(),
            'games' => array_map(fn (Game $g) => $g->getId(), $e->getGames()),
            'characters' => $e->getCharacters(),
            'sources' => array_map(fn (Source $s) => $s->getId(), $e->getSources()),
            'note' => $e->getNote(),
        ], $events->findChronological()));
    }

    #[Route('/sources', name: 'sources')]
    public function sources(SourceRepository $sources): JsonResponse
    {
        return $this->json(array_map(fn (Source $s) => [
            'id' => $s->getId(),
            'label' => $s->getLabel(),
            'url' => $s->getUrl(),
        ], $sources->findBy([], ['position' => 'ASC'])));
    }
}
