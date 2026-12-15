<?php

namespace App\Tests\Functional;

use App\Entity\Chronicle;
use App\Entity\Event;
use App\Entity\Game;
use App\Entity\Source;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class EntityValidationTest extends DatabaseTestCase
{
    public function testIdsMustBeSlugs(): void
    {
        $chronicle = (new Chronicle('Ère X'))->setName('n')->setTitle('t')->setPeriod('p')->setSummary('s');

        self::assertSame(['id'], $this->invalidFields($chronicle));
    }

    public function testIdsMustBeUnique(): void
    {
        $chronicle = (new Chronicle('ere-x'))->setName('n')->setTitle('t')->setPeriod('p')->setSummary('s');

        self::assertSame(['id'], $this->invalidFields($chronicle));
    }

    public function testGameLinksMustBeHttpUrls(): void
    {
        $game = $this->em->find(Game::class, 'x')->setSources([['label' => 'Lien', 'url' => 'javascript:alert(1)']]);

        self::assertSame(['sources[0][url]'], $this->invalidFields($game));
    }

    public function testSourceUrlMustBeHttp(): void
    {
        $source = $this->em->find(Source::class, 'wiki')->setUrl('data:text/html,x');

        self::assertSame(['url'], $this->invalidFields($source));
    }

    public function testAnEventNeedsAnEraAndAGame(): void
    {
        $event = (new Event('nouveau'))->setTitle('Titre')->setSummary('Résumé');

        self::assertSame(['era', 'games'], $this->invalidFields($event));
    }

    public function testValidEntitiesPass(): void
    {
        self::assertSame([], $this->invalidFields($this->em->find(Event::class, 'livre')));
    }

    /** @return list<string> */
    private function invalidFields(object $entity): array
    {
        $fields = [];
        foreach (static::getContainer()->get(ValidatorInterface::class)->validate($entity) as $violation) {
            $fields[] = $violation->getPropertyPath();
        }
        sort($fields);

        return array_values(array_unique($fields));
    }
}
