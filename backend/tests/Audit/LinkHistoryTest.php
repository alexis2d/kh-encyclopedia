<?php

namespace App\Tests\Audit;

use App\Audit\LinkHistory;
use App\Entity\Chronicle;
use App\Entity\Era;
use App\Entity\Event;
use App\Entity\EventGame;
use App\Entity\Game;
use App\Entity\OrderedLink;
use PHPUnit\Framework\TestCase;

final class LinkHistoryTest extends TestCase
{
    private LinkHistory $history;
    private Event $event;

    protected function setUp(): void
    {
        $this->history = new LinkHistory();
        $this->event = new Event('livre', new Era('contes', new Chronicle('ere-x')));
    }

    public function testAfterListsTargetsByPosition(): void
    {
        $links = [$this->link('uc', 1), $this->link('x', 0)];

        self::assertSame(['x', 'uc'], $this->history->after($links));
    }

    public function testBeforeRestoresTheOldOrderOfReorderedLinks(): void
    {
        $x = $this->link('x', 1);
        $uc = $this->link('uc', 0);
        $oldPositions = [spl_object_id($x) => 0, spl_object_id($uc) => 1];

        $before = $this->history->before([$uc, $x], [], [], fn (OrderedLink $l) => $oldPositions[spl_object_id($l)]);

        self::assertSame(['x', 'uc'], $before);
    }

    public function testBeforeIgnoresAddedLinksAndRestoresRemovedOnes(): void
    {
        $kept = $this->link('x', 0);
        $added = $this->link('dr', 1);
        $removed = $this->link('uc', 1);

        $before = $this->history->before([$kept, $added], [$added], [$removed], fn (OrderedLink $l) => $l->getPosition());

        self::assertSame(['x', 'uc'], $before);
    }

    private function link(string $gameId, int $position): EventGame
    {
        return new EventGame($this->event, new Game($gameId), $position);
    }
}
