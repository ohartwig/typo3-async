<?php

declare(strict_types=1);

namespace Koh\Typo3Async\Infrastructure\Image;

use TYPO3\CMS\Core\Resource\ProcessedFile;

/**
 * The stand-in for a variant that hides part of the image (a crop, a mask, a
 * "c" dimension): a plain neutral area in the variant's own size and format,
 * drawn with PHP's GD, so the request starts no external program (owner
 * decision 2026-12-29). The original would show what the editor cut away --
 * to the visitor and to an edge cache in front of the page.
 *
 * It is a file of its own in the processing folder, named after the variant
 * with NAME_MARKER before the extension, so its URL is not the URL the real
 * variant gets: a browser or edge cache that kept the placeholder never
 * serves it in place of the variant. A file per stand-in, not one shared:
 * TYPO3 deletes the file with its processed record (a replaced original,
 * the maintenance tool), and a shared file would vanish for every other
 * stand-in with it.
 */
final class NeutralPlaceholder
{
    public const NAME_MARKER = '-koh-pending';

    /** Light neutral grey, the same in every format. */
    private const GREY = 0xE6;

    /** Larger boxes are drawn at this size; the record still carries the target size. */
    public const MAX_SIDE = 4000;

    /** @var array<string, string> target extension => GD writer */
    private const WRITERS = [
        'jpg' => 'imagejpeg',
        'jpeg' => 'imagejpeg',
        'png' => 'imagepng',
        'gif' => 'imagegif',
        'webp' => 'imagewebp',
        'avif' => 'imageavif',
    ];

    /** Whether a placeholder can be drawn for $extension here. */
    public static function supports(string $extension): bool
    {
        $writer = self::WRITERS[strtolower($extension)] ?? null;

        return null !== $writer && \function_exists('imagecreatetruecolor') && \function_exists($writer);
    }

    /** The placeholder's name for the variant named $targetName. */
    public static function nameFor(string $targetName): string
    {
        $dot = strrpos($targetName, '.');

        return false === $dot
            ? $targetName . self::NAME_MARKER
            : substr($targetName, 0, $dot) . self::NAME_MARKER . substr($targetName, $dot);
    }

    public static function isPlaceholderName(string $name): bool
    {
        $dot = strrpos($name, '.');
        $stem = false === $dot ? $name : substr($name, 0, $dot);

        return str_ends_with($stem, self::NAME_MARKER);
    }

    /**
     * Whether $file is a stand-in of either kind: TYPO3's "use the original"
     * record, or a placeholder file.
     */
    public static function isStandIn(ProcessedFile $file): bool
    {
        return $file->usesOriginalFile() || self::isPlaceholderName($file->getName());
    }

    /**
     * Draws the placeholder into a temporary file and returns its path; the
     * storage moves it into the processing folder.
     */
    public static function draw(int $width, int $height, string $extension): string
    {
        $writer = self::WRITERS[strtolower($extension)] ?? null;
        if (null === $writer || !self::supports($extension)) {
            throw new \LogicException(\sprintf('No placeholder for "%s" here', $extension), 1767000001);
        }
        $image = imagecreatetruecolor(max(1, min(self::MAX_SIDE, $width)), max(1, min(self::MAX_SIDE, $height)));
        if (false === $image) {
            throw new \RuntimeException('GD could not create the placeholder', 1767000002);
        }
        $grey = imagecolorallocate($image, self::GREY, self::GREY, self::GREY);
        imagefill($image, 0, 0, false === $grey ? 0 : $grey);
        $path = tempnam(sys_get_temp_dir(), 'koh-async-placeholder');
        if (false === $path || !$writer($image, $path)) {
            throw new \RuntimeException('GD could not write the placeholder', 1767000003);
        }

        return $path;
    }
}
