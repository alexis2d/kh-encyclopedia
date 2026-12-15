<?php

namespace App\Tests\Import;

use App\Import\InvalidDataException;
use App\Import\JsonDataReader;
use PHPUnit\Framework\TestCase;

final class JsonDataReaderTest extends TestCase
{
    private const FIXTURES = __DIR__.'/../fixtures/data';

    private string $dir;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir().'/kh-reader-'.bin2hex(random_bytes(4));
        mkdir($this->dir);
        foreach (glob(self::FIXTURES.'/*.json') as $file) {
            copy($file, $this->dir.'/'.basename($file));
        }
    }

    protected function tearDown(): void
    {
        array_map(unlink(...), glob($this->dir.'/*'));
        rmdir($this->dir);
    }

    public function testReadsEveryFile(): void
    {
        $data = (new JsonDataReader())->read($this->dir.'/');

        self::assertCount(2, $data->chronicles);
        self::assertCount(2, $data->games);
        self::assertCount(1, $data->eras);
        self::assertCount(2, $data->events);
        self::assertSame(['wiki', 'article'], array_keys($data->sources));
    }

    public function testMissingFileIsReportedWithoutItsFullPath(): void
    {
        unlink($this->dir.'/games.json');

        $this->expectException(InvalidDataException::class);
        $this->expectExceptionMessage('Fichier introuvable : games.json');

        (new JsonDataReader())->read($this->dir);
    }

    public function testInvalidJsonIsReported(): void
    {
        file_put_contents($this->dir.'/sources.json', '{ pas du json');

        $this->expectException(InvalidDataException::class);
        $this->expectExceptionMessage("sources.json n'est pas un JSON valide");

        (new JsonDataReader())->read($this->dir);
    }

    public function testEventsFileNeedsErasAndEvents(): void
    {
        file_put_contents($this->dir.'/events.json', '{ "events": [] }');

        $this->expectException(InvalidDataException::class);
        $this->expectExceptionMessage('« eras » et « events »');

        (new JsonDataReader())->read($this->dir);
    }

    public function testScalarContentIsRejected(): void
    {
        file_put_contents($this->dir.'/chronicles.json', '"texte"');

        $this->expectException(InvalidDataException::class);
        $this->expectExceptionMessage('chronicles.json doit contenir un objet ou une liste.');

        (new JsonDataReader())->read($this->dir);
    }
}
