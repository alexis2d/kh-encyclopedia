<?php

namespace App\Tests\Api;

use App\Api\EventPosition;
use App\Entity\Event;
use PHPUnit\Framework\TestCase;

final class EventPositionTest extends TestCase
{
    /** @var list<Event> */
    private array $events;

    protected function setUp(): void
    {
        $this->events = [new Event('a'), new Event('b'), new Event('c')];
    }

    public function testMiddleEventHasBothNeighbours(): void
    {
        $position = EventPosition::find($this->events, 'b');

        self::assertSame($this->events[1], $position->event);
        self::assertSame(2, $position->number);
        self::assertSame(3, $position->total);
        self::assertSame($this->events[0], $position->previous);
        self::assertSame($this->events[2], $position->next);
    }

    public function testFirstAndLastEventsHaveOneNeighbour(): void
    {
        self::assertNull(EventPosition::find($this->events, 'a')->previous);
        self::assertNull(EventPosition::find($this->events, 'c')->next);
    }

    public function testUnknownEventIsNotFound(): void
    {
        self::assertNull(EventPosition::find($this->events, 'z'));
        self::assertNull(EventPosition::find([], 'a'));
    }
}
