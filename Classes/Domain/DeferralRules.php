<?php

declare(strict_types=1);

namespace Koh\Typo3Async\Domain;

/**
 * Which processing tasks a request leaves to the consumer.
 *
 * Image previews and crop/scale/mask tasks of a raster image with known
 * dimensions, in a web request, whose target file is not there yet. Not:
 *
 *  - SVG: TYPO3 scales and crops it in PHP, no external program involved;
 *    its own processor runs before this one anyway.
 *  - Unknown dimensions: the stand-in needs the target size so the page
 *    lays out as it will with the real variant.
 *  - A target that exists already: TYPO3 only has to update its record,
 *    which needs no external program.
 *  - Outside a web request (CLI, the consumer itself): there the variant is
 *    simply made.
 *  - A variant that hides part of the image (a crop area, a mask, or a
 *    width or height with "c", crop to the box) where no neutral
 *    placeholder can be drawn for its format. The original would show what
 *    the editor cut away, so such a variant gets a placeholder as its
 *    stand-in (owner decision 2026-12-29, NeutralPlaceholder) and, where
 *    there is none, is made in the request as without deferral (owner
 *    decision 2026-12-27).
 */
final class DeferralRules
{
    public const TASK_NAMES = ['Preview', 'CropScaleMask'];

    public static function defers(
        string $taskType,
        string $taskName,
        string $extension,
        int $width,
        int $height,
        bool $targetExists,
        bool $inWebRequest,
        bool $hidesPartOfTheImage = false,
        bool $placeholderAvailable = false,
    ): bool {
        return $inWebRequest
            && (!$hidesPartOfTheImage || $placeholderAvailable)
            && 'Image' === $taskType
            && \in_array($taskName, self::TASK_NAMES, true)
            && 'svg' !== strtolower($extension)
            && $width > 0
            && $height > 0
            && !$targetExists;
    }

    /**
     * Whether a processing configuration leaves part of the source out of
     * the variant. `crop` is TYPO3's Area (empty when no crop is set), a
     * string, or null; `maskImages` a mask set; a dimension like "300c",
     * "300c+20" or "300c-50" crops to the box.
     *
     * @param array<array-key, mixed> $configuration
     */
    public static function hidesPartOfTheImage(array $configuration): bool
    {
        $crop = $configuration['crop'] ?? null;
        if (\is_object($crop)) {
            if (!method_exists($crop, 'isEmpty') || !$crop->isEmpty()) {
                return true;
            }
        } elseif (\is_string($crop)) {
            if ('' !== trim($crop)) {
                return true;
            }
        } elseif (null !== $crop && false !== $crop && [] !== $crop) {
            return true;
        }
        $mask = $configuration['maskImages'] ?? null;
        if (null !== $mask && false !== $mask && '' !== $mask && [] !== $mask) {
            return true;
        }
        foreach (['width', 'height'] as $side) {
            $value = $configuration[$side] ?? null;
            if (\is_string($value) && 1 === preg_match('/^\s*\d+(?:\.\d+)?\s*c/i', $value)) {
                return true;
            }
        }

        return false;
    }
}
