<?php

declare(strict_types=1);

namespace Koh\Typo3Async\Infrastructure\Image;

/**
 * The message: make the variant a request left to the consumer. Carries the
 * uid of the stand-in record only (DeferredImageProcessor); the consumer reads
 * everything else fresh.
 */
final class ProduceDeferredVariant
{
    public function __construct(public readonly int $processedFileUid) {}
}
