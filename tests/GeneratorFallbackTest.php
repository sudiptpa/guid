<?php

declare(strict_types=1);

namespace Sujip\Guid\Tests;

use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;
use PHPUnit\Framework\TestCase;
use Sujip\Guid\DefaultGenerator;

#[RunTestsInSeparateProcesses]
#[PreserveGlobalState(false)]
final class GeneratorFallbackTest extends TestCase
{
    protected function setUp(): void
    {
        require __DIR__ . '/Fixtures/overrides.php';
    }

    public function testComGuidIsReturnedAsProvided(): void
    {
        $GLOBALS['guid_com'] = '{6B29FC40-CA47-4067-B31D-00DD010662DA}';
        $generator = new DefaultGenerator();

        self::assertSame('6B29FC40-CA47-4067-B31D-00DD010662DA', $generator->generate());
        self::assertSame('{6B29FC40-CA47-4067-B31D-00DD010662DA}', $generator->generate(false));
    }

    public function testRandomBytesAreUsedWhenComFails(): void
    {
        $GLOBALS['guid_com'] = false;

        self::assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/',
            (new DefaultGenerator())->generate()
        );
    }

    public function testOpensslIsUsedWhenRandomBytesFails(): void
    {
        $GLOBALS['guid_random_fails'] = true;
        $GLOBALS['guid_openssl'] = str_repeat("\xff", 16);
        $generator = new DefaultGenerator();

        self::assertSame('ffffffff-ffff-4fff-bfff-ffffffffffff', $generator->generate());
        self::assertSame('{ffffffff-ffff-4fff-bfff-ffffffffffff}', $generator->generate(false));
    }

    public function testHashFallbackIsUsedWhenNoRandomSourceWorks(): void
    {
        $GLOBALS['guid_random_fails'] = true;
        $generator = new DefaultGenerator();
        $pattern = '[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}';

        self::assertMatchesRegularExpression('/^' . $pattern . '$/', $generator->generate());
        self::assertMatchesRegularExpression('/^\{' . $pattern . '\}$/', $generator->generate(false));
    }

    public function testShortOpensslOutputFallsBackToHash(): void
    {
        $GLOBALS['guid_random_fails'] = true;
        $GLOBALS['guid_openssl'] = 'short';

        self::assertSame(36, strlen((new DefaultGenerator())->generate()));
    }
}
