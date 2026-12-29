<?php

declare(strict_types=1);

namespace Koh\Typo3Async\Infrastructure\Image;

use Koh\Typo3Async\Domain\DeferredImageProcessing;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Resource\Event\AfterFileProcessingEvent;

/**
 * Notes every further page that renders a stand-in while the consumer has not
 * replaced it yet.
 *
 * DeferredImageProcessor only runs for the first request: after that the
 * stand-in is a processed record like any other and TYPO3 does not ask a
 * processor again. A second page that renders the same image in that window
 * caches the original's URL too, and has to be flushed with the first. One
 * indexed lookup per processed image of an uncached page, and only where
 * deferred processing is on.
 */
final class NotePagesShowingStandIns
{
    public function __construct(
        private readonly DeferredImageProcessing $mode,
        private readonly DeferredVariantLedger $ledger,
    ) {}

    #[AsEventListener(identifier: 'koh-async/note-pages-showing-stand-ins')]
    public function __invoke(AfterFileProcessingEvent $event): void
    {
        if (!$this->mode->isEnabled()) {
            return;
        }
        $request = $GLOBALS['TYPO3_REQUEST'] ?? null;
        $page = DeferredImageProcessor::pageOf($request instanceof ServerRequestInterface ? $request : null);
        $processed = $event->getProcessedFile();
        if (0 === $page || !$processed->isPersisted() || !NeutralPlaceholder::isStandIn($processed)) {
            return;
        }
        $this->ledger->alsoShownOn($processed->getUid(), $page, time());
    }
}
