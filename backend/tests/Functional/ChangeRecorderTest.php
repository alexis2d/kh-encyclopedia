<?php

namespace App\Tests\Functional;

use App\Entity\ChangeLog;
use App\Entity\Event;

final class ChangeRecorderTest extends DatabaseTestCase
{
    public function testImportsAndScriptsWithoutLoggedInUserAreNotRecorded(): void
    {
        $this->em->find(Event::class, 'livre')->setTitle('Modifié en ligne de commande');
        $this->em->flush();

        self::assertSame([], $this->findAll(ChangeLog::class));
    }
}
