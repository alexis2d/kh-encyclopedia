<?php

namespace App\Tests\Audit;

use App\Audit\ValueNormalizer;
use App\Entity\Chronicle;
use PHPUnit\Framework\TestCase;

final class ValueNormalizerTest extends TestCase
{
    private ValueNormalizer $normalizer;

    protected function setUp(): void
    {
        $this->normalizer = new ValueNormalizer();
    }

    public function testScalarsAreKept(): void
    {
        self::assertSame('texte', $this->normalizer->normalize('texte'));
        self::assertSame(10, $this->normalizer->normalize(10));
        self::assertTrue($this->normalizer->normalize(true));
        self::assertNull($this->normalizer->normalize(null));
    }

    public function testEntitiesBecomeTheirId(): void
    {
        self::assertSame('ere-x', $this->normalizer->normalize(new Chronicle('ere-x')));
    }

    public function testDatesAreFormatted(): void
    {
        self::assertSame('2026-12-15T10:00:00+00:00', $this->normalizer->normalize(new \DateTimeImmutable('2026-12-15 10:00', new \DateTimeZone('UTC'))));
    }

    public function testArraysAreNormalizedRecursively(): void
    {
        self::assertSame(
            ['ere-x', ['label' => 'Wiki']],
            $this->normalizer->normalize([new Chronicle('ere-x'), ['label' => 'Wiki']]),
        );
    }

    public function testOtherObjectsBecomeTheirClassName(): void
    {
        self::assertSame(\stdClass::class, $this->normalizer->normalize(new \stdClass()));
    }
}
