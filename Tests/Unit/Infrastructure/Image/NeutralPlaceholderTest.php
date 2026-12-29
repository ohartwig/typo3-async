<?php

declare(strict_types=1);

namespace Koh\Typo3Async\Tests\Unit\Infrastructure\Image;

use Koh\Typo3Async\Infrastructure\Image\NeutralPlaceholder;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class NeutralPlaceholderTest extends TestCase
{
    #[Test]
    public function itsNameIsNotTheVariantsName(): void
    {
        self::assertSame('csm_photo_0a1b2c-koh-pending.jpg', NeutralPlaceholder::nameFor('csm_photo_0a1b2c.jpg'));
        self::assertSame('noextension-koh-pending', NeutralPlaceholder::nameFor('noextension'));
        self::assertTrue(NeutralPlaceholder::isPlaceholderName('csm_photo_0a1b2c-koh-pending.jpg'));
        self::assertTrue(NeutralPlaceholder::isPlaceholderName('noextension-koh-pending'));
        self::assertFalse(NeutralPlaceholder::isPlaceholderName('csm_photo_0a1b2c.jpg'));
        self::assertFalse(NeutralPlaceholder::isPlaceholderName('photo-koh-pending-not.jpg'));
    }

    #[Test]
    public function onlyFormatsGdCanWriteAreSupported(): void
    {
        self::assertFalse(NeutralPlaceholder::supports('tif'));
        self::assertFalse(NeutralPlaceholder::supports('svg'));
        self::assertSame(\function_exists('imagepng'), NeutralPlaceholder::supports('PNG'));
        $this->expectException(\LogicException::class);
        NeutralPlaceholder::draw(10, 10, 'tif');
    }

    #[Test]
    public function itIsAPlainGreyImageInTheBoxOfTheVariant(): void
    {
        if (!NeutralPlaceholder::supports('png')) {
            self::markTestSkipped('GD without PNG');
        }
        $path = NeutralPlaceholder::draw(120, 80, 'png');
        $size = getimagesize($path);
        self::assertIsArray($size);
        self::assertSame([120, 80, 'image/png'], [$size[0], $size[1], $size['mime']]);
        $image = imagecreatefrompng($path);
        self::assertNotFalse($image);
        self::assertSame(0xE6E6E6, imagecolorat($image, 0, 0) & 0xFFFFFF);
        self::assertSame(0xE6E6E6, imagecolorat($image, 119, 79) & 0xFFFFFF);
        unlink($path);

        $capped = NeutralPlaceholder::draw(NeutralPlaceholder::MAX_SIDE * 2, 1, 'png');
        self::assertSame(NeutralPlaceholder::MAX_SIDE, getimagesize($capped)[0] ?? null);
        unlink($capped);
    }
}
