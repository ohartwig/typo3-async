<?php

declare(strict_types=1);

namespace Koh\Typo3Async\Infrastructure\Image;

use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Log\LoggerInterface;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Context\FileProcessingAspect;
use TYPO3\CMS\Core\Resource\Exception\FileDoesNotExistException;
use TYPO3\CMS\Core\Resource\ProcessedFileRepository;

/**
 * Replaces a stand-in (DeferredImageProcessor) with the variant, in the
 * consumer, where ImageMagick is.
 *
 * The stand-in row is removed and the original processed again with the
 * stand-in's own task type and instructions, through File::process() -- the
 * call the page made -- so the same instructions land on a real processed
 * file and the next render finds it. Then the pages that showed the stand-in
 * are flushed from the page cache (tag pageId_<uid>) and DeferredVariantProduced
 * tells an edge cache to follow.
 *
 * Idempotent: a stand-in the ledger no longer knows is done, and a row that
 * no longer is a stand-in (its identifier is not the original's any more) is
 * left alone. A placeholder file (NeutralPlaceholder) is deleted with its row.
 * A record or original deleted in between is not an error. Any
 * other failure propagates, so the worker retries and finally parks the message.
 */
final class ProduceDeferredVariantHandler
{
    /** ProcessedFileRepository::findByUid() for a row that is not there. */
    private const ROW_NOT_FOUND = 1695122090;

    public function __construct(
        private readonly ProcessedFileRepository $processedFiles,
        private readonly DeferredVariantLedger $ledger,
        private readonly CacheManager $cacheManager,
        private readonly EventDispatcherInterface $events,
        private readonly Context $context,
        private readonly LoggerInterface $logger,
    ) {}

    public function __invoke(ProduceDeferredVariant $message): void
    {
        $uid = $message->processedFileUid;
        $pages = $this->ledger->pagesOf($uid);
        if ([] === $pages) {
            return;
        }
        try {
            $standIn = $this->processedFiles->findByUid($uid);
        } catch (FileDoesNotExistException|\RuntimeException $gone) {
            if ($gone instanceof \RuntimeException && self::ROW_NOT_FOUND !== $gone->getCode()) {
                throw $gone;
            }
            $this->logger->info('Stand-in {uid} is gone, nothing to produce', ['uid' => $uid]);
            $this->ledger->forget($uid);

            return;
        }
        $original = $standIn->getOriginalFile();
        if ($original->isMissing() || !NeutralPlaceholder::isStandIn($standIn)) {
            $this->ledger->forget($uid);

            return;
        }
        $taskType = $standIn->getTaskIdentifier();
        $instructions = $standIn->getProcessingConfiguration();

        if (!$standIn->usesOriginalFile() && $standIn->exists()) {
            $standIn->delete(true);
        }
        $this->processedFiles->removeByUids([$uid]);
        $this->context->setAspect('fileProcessing', new FileProcessingAspect(false));
        $original->process($taskType, $instructions);
        $this->ledger->forget($uid);

        $tags = array_map(static fn(int $page): string => 'pageId_' . $page, array_values(array_filter($pages, static fn(int $page): bool => $page > 0)));
        if ([] !== $tags) {
            $this->cacheManager->flushCachesInGroupByTags('pages', $tags);
        }
        $this->events->dispatch(new DeferredVariantProduced($uid, $pages));
    }
}
