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
    ): bool {
        return $inWebRequest
            && 'Image' === $taskType
            && \in_array($taskName, self::TASK_NAMES, true)
            && 'svg' !== strtolower($extension)
            && $width > 0
            && $height > 0
            && !$targetExists;
    }
}
