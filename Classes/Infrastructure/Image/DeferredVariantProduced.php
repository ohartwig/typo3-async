<?php

declare(strict_types=1);

namespace Koh\Typo3Async\Infrastructure\Image;

/**
 * PSR-14 event, dispatched in the consumer after a deferred variant was made
 * and the TYPO3 page cache of the pages that showed the stand-in was flushed.
 *
 * For whatever caches those pages further out: an edge cache purges the
 * pages' URLs here, or visitors keep the stand-in until its entry expires.
 *
 * @see DeferredImageProcessor
 */
final class DeferredVariantProduced
{
    /**
     * @param list<int> $pageUids pages that rendered the stand-in; 0 is a backend view
     */
    public function __construct(
        public readonly int $processedFileUid,
        public readonly array $pageUids,
    ) {}
}
