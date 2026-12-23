<?php

declare(strict_types=1);

namespace SuiteCrmExt\Pwa\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SuiteCrmExt\Pwa\ClientColour;
use SuiteCrmExt\Pwa\Manifest;

/** The colour of the client's header: believed only when it is one. */
final class ClientColourTest extends TestCase
{
    /** @return iterable<string, array{mixed, string}> */
    public static function colours(): iterable
    {
        yield 'une couleur' => ['#035c8c', '#035c8c'];
        yield 'en majuscules' => ['#035C8C', '#035c8c'];
        yield 'absente' => [null, Manifest::THEME_COLOR];
        yield 'vide' => ['', Manifest::THEME_COLOR];
        yield 'trois chiffres' => ['#fff', Manifest::THEME_COLOR];
        yield 'un nom' => ['red', Manifest::THEME_COLOR];
        yield 'suivie d’autre chose' => ["#035c8c\n", Manifest::THEME_COLOR];
        yield 'du code' => ['#035c8c"><script>', Manifest::THEME_COLOR];
    }

    #[DataProvider('colours')]
    public function testOnlyASixDigitCodeIsBelieved(mixed $stored, string $expected): void
    {
        self::assertSame($expected, ClientColour::checked($stored));
    }

    public function testTheTextReadsOnTheColour(): void
    {
        self::assertSame('#fff', ClientColour::textOn(Manifest::THEME_COLOR));
        self::assertSame('#fff', ClientColour::textOn('#035c8c'));
        self::assertSame('#000', ClientColour::textOn('#ffd400'));
    }
}
