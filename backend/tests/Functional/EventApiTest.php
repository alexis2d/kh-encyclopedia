<?php

namespace App\Tests\Functional;

use App\Entity\Chronicle;

final class EventApiTest extends DatabaseTestCase
{
    public function testReturnsAnEventWithItsPlaceInTheChronicle(): void
    {
        $page = $this->getJson('/api/chronicles/ere-x/events/unions');

        self::assertResponseIsSuccessful();
        self::assertSame('ere-x', $page['chronicle']['id']);
        self::assertSame('contes', $page['era']['id']);
        self::assertSame('Les Unions', $page['event']['title']);
        self::assertSame([2, 2], [$page['number'], $page['total']]);
        self::assertSame(['id' => 'livre', 'title' => 'Le livre'], $page['previous']);
        self::assertNull($page['next']);
        self::assertSame(['x'], array_column($page['games'], 'id'));
    }

    public function testReturnsTheDetailedStory(): void
    {
        $page = $this->getJson('/api/chronicles/ere-x/events/livre');

        self::assertSame("Premier paragraphe.\n\nSecond paragraphe.", $page['event']['details']);
        self::assertSame(['article', 'wiki'], array_column($page['sources'], 'id'));
    }

    public function testUnknownEventIsNotFound(): void
    {
        $this->client->request('GET', '/api/chronicles/ere-x/events/inconnu');

        self::assertResponseStatusCodeSame(404);
    }

    public function testEventOfAnotherChronicleIsNotFound(): void
    {
        $this->client->request('GET', '/api/chronicles/saga/events/livre');

        self::assertResponseStatusCodeSame(404);
    }

    public function testEventOfAnUnpublishedChronicleIsNotFound(): void
    {
        $this->em->find(Chronicle::class, 'ere-x')->setPublished(false);
        $this->em->flush();

        $this->client->request('GET', '/api/chronicles/ere-x/events/livre');

        self::assertResponseStatusCodeSame(404);
    }

    /** @return array<string, mixed> */
    private function getJson(string $url): array
    {
        $this->client->request('GET', $url);

        return json_decode($this->client->getResponse()->getContent(), true, flags: \JSON_THROW_ON_ERROR);
    }
}
