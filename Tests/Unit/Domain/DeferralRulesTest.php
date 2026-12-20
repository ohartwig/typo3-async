<?php

declare(strict_types=1);

namespace Koh\Typo3Async\Tests\Unit\Domain;

use Koh\Typo3Async\Domain\DeferralRules;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class DeferralRulesTest extends TestCase
{
    #[Test]
    public function aMissingRasterVariantInAWebRequestIsDeferred(): void
    {
        self::assertTrue(DeferralRules::defers('Image', 'CropScaleMask', 'jpg', 4000, 3000, false, true));
        self::assertTrue(DeferralRules::defers('Image', 'Preview', 'PNG', 800, 600, false, true), 'backend previews too, extension case-blind');
    }

    /**
     * @return iterable<string, array{string, string, string, int, int, bool, bool}>
     */
    public static function notDeferred(): iterable
    {
        yield 'outside a web request (CLI, the consumer)' => ['Image', 'CropScaleMask', 'jpg', 4000, 3000, false, false];
        yield 'the target exists already' => ['Image', 'CropScaleMask', 'jpg', 4000, 3000, true, true];
        yield 'SVG, scaled in PHP' => ['Image', 'CropScaleMask', 'svg', 4000, 3000, false, true];
        yield 'SVG in capitals' => ['Image', 'CropScaleMask', 'SVG', 4000, 3000, false, true];
        yield 'unknown width' => ['Image', 'CropScaleMask', 'jpg', 0, 3000, false, true];
        yield 'unknown height' => ['Image', 'CropScaleMask', 'jpg', 4000, 0, false, true];
        yield 'another task of the image type' => ['Image', 'Other', 'jpg', 4000, 3000, false, true];
        yield 'another task type' => ['Document', 'Preview', 'pdf', 4000, 3000, false, true];
    }

    #[Test]
    #[DataProvider('notDeferred')]
    public function everythingElseIsLeftToTypo3(string $type, string $name, string $extension, int $width, int $height, bool $exists, bool $web): void
    {
        self::assertFalse(DeferralRules::defers($type, $name, $extension, $width, $height, $exists, $web));
    }
}
