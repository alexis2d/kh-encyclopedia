<?php

namespace App\Tests\Functional;

use App\Entity\ChangeLog;
use App\Entity\Event;
use App\Entity\Game;
use App\Entity\Source;

final class AdminContentTest extends DatabaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->logInAsAdmin();
    }

    public function testEditingAnEventSavesItAndRecordsTheChange(): void
    {
        $this->submitEdit('/admin/event/livre/edit', 'Event', [
            'title' => 'Le livre, nouveau titre',
            'games' => ['x', 'uc'],
        ]);

        self::assertResponseRedirects();
        $event = $this->em->find(Event::class, 'livre');
        self::assertSame('Le livre, nouveau titre', $event->getTitle());
        self::assertSame(['x', 'uc'], array_map(fn (Game $g) => $g->getId(), $event->getGames()));

        [$log] = $this->findAll(ChangeLog::class);
        self::assertSame(ChangeLog::UPDATE, $log->getAction());
        self::assertSame(self::ADMIN_EMAIL, $log->getAuthor());
        self::assertSame(['event', 'livre'], [$log->getEntityType(), $log->getEntityId()]);
        self::assertSame([
            'title' => ['old' => 'Le livre', 'new' => 'Le livre, nouveau titre'],
            'games' => ['old' => ['uc', 'x'], 'new' => ['x', 'uc']],
        ], $log->getChanges());

        $this->client->request('GET', '/api/chronicles/ere-x');
        $api = json_decode($this->client->getResponse()->getContent(), true);
        self::assertSame(['x', 'uc'], $api['events'][0]['games']);
    }

    public function testTheDetailedStoryCanBeEdited(): void
    {
        $this->submitEdit('/admin/event/unions/edit', 'Event', ['details' => 'Un récit plus long.']);

        self::assertSame('Un récit plus long.', $this->em->find(Event::class, 'unions')->getDetails());
        [$log] = $this->findAll(ChangeLog::class);
        self::assertSame(['details' => ['old' => null, 'new' => 'Un récit plus long.']], $log->getChanges());
    }

    public function testRemovingASourceIsRecorded(): void
    {
        $this->submitEdit('/admin/event/livre/edit', 'Event', ['sources' => ['wiki']]);

        [$log] = $this->findAll(ChangeLog::class);
        self::assertSame(['sources' => ['old' => ['article', 'wiki'], 'new' => ['wiki']]], $log->getChanges());
    }

    public function testSavingWithoutChangesRecordsNothing(): void
    {
        $this->submitEdit('/admin/event/livre/edit', 'Event', []);

        self::assertResponseRedirects();
        self::assertSame([], $this->findAll(ChangeLog::class));
    }

    public function testCreatingASourceIsRecorded(): void
    {
        $this->submitEdit('/admin/source/new', 'Source', [
            'id' => 'khinsider',
            'position' => '5',
            'label' => 'KHInsider',
            'url' => 'https://www.khinsider.com',
        ]);

        self::assertResponseRedirects();
        self::assertNotNull($this->em->find(Source::class, 'khinsider'));
        [$log] = $this->findAll(ChangeLog::class);
        self::assertSame(ChangeLog::CREATE, $log->getAction());
        self::assertSame(['old' => null, 'new' => 'https://www.khinsider.com'], $log->getChanges()['url']);
    }

    public function testAnUnsafeUrlIsRejected(): void
    {
        $this->submitEdit('/admin/source/wiki/edit', 'Source', ['url' => 'javascript:alert(1)']);

        self::assertResponseStatusCodeSame(422);
        self::assertSame('https://example.org/wiki', $this->findSource('wiki')->getUrl());
        self::assertSame([], $this->findAll(ChangeLog::class));
    }

    public function testAnInvalidColorIsRejected(): void
    {
        $this->submitEdit('/admin/game/x/edit', 'Game', ['color' => 'red']);

        self::assertResponseStatusCodeSame(422);
    }

    public function testAGameStillUsedByEventsCannotBeDeleted(): void
    {
        $this->delete('/admin/game/x');

        self::assertNotNull($this->em->find(Game::class, 'x'));
        self::assertSame([], $this->findAll(ChangeLog::class));
        $this->client->followRedirect();
        self::assertSelectorTextContains('.alert-danger', 'événement(s) se déroulent encore dans ce jeu');
    }

    public function testTheBlockedDeletionMessageEscapesTheName(): void
    {
        $this->submitEdit('/admin/game/x/edit', 'Game', ['name' => '<img src=x onerror=alert(1)>']);

        $this->delete('/admin/game/x');
        $this->client->followRedirect();

        self::assertSelectorNotExists('.alert-danger img');
        self::assertSelectorTextContains('.alert-danger', '<img src=x onerror=alert(1)>');
    }

    public function testDeletingAnEventKeepsASnapshotInTheHistory(): void
    {
        $this->delete('/admin/event/livre');

        self::assertNull($this->em->find(Event::class, 'livre'));
        [$log] = $this->findAll(ChangeLog::class);
        self::assertSame(ChangeLog::DELETE, $log->getAction());
        self::assertSame(['old' => 'Le livre', 'new' => null], $log->getChanges()['title']);
        self::assertSame(['old' => ['uc', 'x'], 'new' => null], $log->getChanges()['games']);
    }

    public function testTheHistoryPageListsAndDetailsChanges(): void
    {
        $this->submitEdit('/admin/event/livre/edit', 'Event', ['title' => 'Titre modifié']);
        [$log] = $this->findAll(ChangeLog::class);

        $this->client->request('GET', '/admin/change-log');
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('table', 'Titre modifié');

        $this->client->request('GET', '/admin/change-log/'.$log->getId());
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('table', 'Le livre');
    }

    public function testTheHistoryCannotBeEdited(): void
    {
        $this->submitEdit('/admin/event/livre/edit', 'Event', ['title' => 'Titre modifié']);
        [$log] = $this->findAll(ChangeLog::class);

        $this->client->request('GET', '/admin/change-log/'.$log->getId().'/edit');

        self::assertResponseStatusCodeSame(403);
    }

    /** @param array<string, mixed> $values */
    private function submitEdit(string $url, string $formName, array $values): void
    {
        $crawler = $this->client->request('GET', $url);
        $form = $crawler->filter("form[name=$formName]")->form();
        $data = $form->getPhpValues();
        $data[$formName] = array_replace($data[$formName], $values);
        $data['ea']['newForm']['btn'] = 'saveAndReturn';

        $this->client->request('POST', $form->getUri(), $data);
    }

    private function delete(string $url): void
    {
        $crawler = $this->client->request('GET', $url);
        $token = $crawler->filter('#action-confirmation-form input[name=token]')->attr('value');

        $this->client->request('POST', $url.'/delete', ['token' => $token]);
    }

    private function findSource(string $id): Source
    {
        $this->em->clear();

        return $this->em->find(Source::class, $id);
    }
}
