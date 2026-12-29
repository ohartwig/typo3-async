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
    public function aVariantThatHidesPartOfTheImageIsNotDeferred(): void
    {
        self::assertFalse(DeferralRules::defers('Image', 'CropScaleMask', 'jpg', 4000, 3000, false, true, true));
        self::assertTrue(DeferralRules::defers('Image', 'CropScaleMask', 'jpg', 4000, 3000, false, true, true, true), 'with a placeholder for its format');
    }

    /**
     * @return iterable<string, array{array<string, mixed>}>
     */
    public static function hiding(): iterable
    {
        yield 'a crop area' => [['crop' => new class {
            public function isEmpty(): bool
            {
                return false;
            }
        }]];
        yield 'a crop given as a string' => [['crop' => '{"x":0.1,"y":0,"width":0.5,"height":1}']];
        yield 'a crop given as an array' => [['crop' => ['x' => 10]]];
        yield 'an object without isEmpty()' => [['crop' => new \stdClass()]];
        yield 'a mask' => [['maskImages' => ['m_mask' => 'mask.png']]];
        yield 'width cropped to the box' => [['width' => '300c']];
        yield 'height cropped with an offset' => [['height' => '200c-50']];
        yield 'width cropped, capital C' => [['width' => '300C+20']];
    }

    /**
     * @param array<string, mixed> $configuration
     */
    #[Test]
    #[DataProvider('hiding')]
    public function cropsMasksAndBoxCropsHidePartOfTheImage(array $configuration): void
    {
        self::assertTrue(DeferralRules::hidesPartOfTheImage($configuration));
    }

    /**
     * @return iterable<string, array{array<string, mixed>}>
     */
    public static function showingAll(): iterable
    {
        yield 'nothing set' => [[]];
        yield 'a template profile without crop' => [['width' => 100, 'height' => null, 'crop' => null]];
        yield 'an empty crop area' => [['crop' => new class {
            public function isEmpty(): bool
            {
                return true;
            }
        }]];
        yield 'an empty crop string' => [['crop' => ' ']];
        yield 'max width and height' => [['width' => '300m', 'height' => '200m']];
        yield 'plain numbers as strings' => [['width' => '300', 'maxHeight' => '200']];
        yield 'no mask' => [['maskImages' => []]];
    }

    /**
     * @param array<string, mixed> $configuration
     */
    #[Test]
    #[DataProvider('showingAll')]
    public function scalingAloneShowsTheWholeImage(array $configuration): void
    {
        self::assertFalse(DeferralRules::hidesPartOfTheImage($configuration));
    }

    #[Test]
    #[DataProvider('notDeferred')]
    public function everythingElseIsLeftToTypo3(string $type, string $name, string $extension, int $width, int $height, bool $exists, bool $web): void
    {
        self::assertFalse(DeferralRules::defers($type, $name, $extension, $width, $height, $exists, $web));
    }
}
