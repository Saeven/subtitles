<?php

use Circlical\Subtitles\Helpers;
use PHPUnit\Framework\TestCase;

class HelpersTest extends TestCase
{
    /**
     * @dataProvider fileExtensionProvider
     */
    public function testFileExtension(string $filename, string $expected): void
    {
        $this->assertSame($expected, Helpers::fileExtension($filename));
    }

    public function fileExtensionProvider(): array
    {
        return [
            'simple' => ['movie.srt', 'srt'],
            'uppercase' => ['MOVIE.VTT', 'vtt'],
            'multiple dots' => ['my.movie.en.sbv', 'sbv'],
            'path' => ['/tmp/subs/movie.Srt', 'srt'],
        ];
    }
}
