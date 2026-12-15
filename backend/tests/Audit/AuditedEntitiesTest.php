<?php

namespace App\Tests\Audit;

use App\Audit\AuditedEntities;
use App\Entity\ChangeLog;
use App\Entity\Chronicle;
use App\Entity\Era;
use App\Entity\Event;
use App\Entity\Game;
use App\Entity\Source;
use App\Entity\User;
use PHPUnit\Framework\TestCase;

final class AuditedEntitiesTest extends TestCase
{
    public function testContentEntitiesAreAudited(): void
    {
        $audited = new AuditedEntities();

        self::assertSame('chronicle', $audited->typeOf(new Chronicle('ere-x')));
        self::assertSame('era', $audited->typeOf(new Era('contes')));
        self::assertSame('event', $audited->typeOf(new Event('livre')));
        self::assertSame('game', $audited->typeOf(new Game('x')));
        self::assertSame('source', $audited->typeOf(new Source('wiki')));
    }

    public function testOtherEntitiesAreNot(): void
    {
        $audited = new AuditedEntities();

        self::assertNull($audited->typeOf(new User('admin@example.org')));
        self::assertNull($audited->typeOf(new ChangeLog('a', 'create', 'game', 'x', 'X', [])));
    }

    public function testEveryTypeHasALabel(): void
    {
        self::assertSame(array_values(AuditedEntities::TYPES), array_keys(AuditedEntities::LABELS));
    }

    public function testLabelIsTheEntityNameCutTo255Characters(): void
    {
        $audited = new AuditedEntities();

        self::assertSame('Kingdom Hearts χ', $audited->labelOf((new Game('x'))->setName('Kingdom Hearts χ')));
        self::assertSame(255, mb_strlen($audited->labelOf((new Game('x'))->setName(str_repeat('é', 300)))));
    }
}
