<?php

declare(strict_types=1);

namespace Koh\Typo3Async\Infrastructure\Image;

use Koh\Typo3Async\Domain\DeferralRules;
use Koh\Typo3Async\Domain\DeferredImageProcessing;
use Psr\Http\Message\ServerRequestInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use TYPO3\CMS\Core\Imaging\Exception\ZeroImageDimensionException;
use TYPO3\CMS\Core\Imaging\ImageDimension;
use TYPO3\CMS\Core\Resource\ProcessedFileRepository;
use TYPO3\CMS\Core\Resource\Processing\ProcessorInterface;
use TYPO3\CMS\Core\Resource\Processing\TaskInterface;

/**
 * Leaves a missing image variant to the consumer instead of making it in the
 * request (decision web-runtime-without-exec): the web image then needs no
 * ImageMagick, no Ghostscript and no shell.
 *
 * In the request it writes a stand-in: the processed-file record TYPO3 itself
 * writes for "use the original file" (setUsesOriginalFile), with the target
 * width and height, so the page lays out as it will with the real variant
 * and the browser scales the original into that box. The next request finds
 * the record as processed and does not come here again. A variant that hides
 * part of the image gets a neutral placeholder file instead of the original
 * (NeutralPlaceholder), with the same size. The stand-in is noted
 * in DeferredVariantLedger with the page that showed it, and one message per
 * stand-in goes to `images_urgent`, which the consumer reads before anything
 * else. ProduceDeferredVariantHandler replaces the stand-in with the variant
 * and flushes the pages.
 *
 * Registered in front of TYPO3's own processors only where
 * DeferredImageProcessing is on (ext_localconf.php); the rules are in
 * DeferralRules. A variant made in the consumer from such a message is
 * evidence for the learner like one made in a request: a template asked for it.
 */
final class DeferredImageProcessor implements ProcessorInterface
{
    public function __construct(
        private readonly DeferredImageProcessing $mode,
        private readonly ProcessedFileRepository $processedFiles,
        private readonly DeferredVariantLedger $ledger,
        private readonly MessageBusInterface $bus,
    ) {}

    public function canProcessTask(TaskInterface $task): bool
    {
        if (!$this->mode->isEnabled()) {
            return false;
        }
        $source = $task->getSourceFile();

        return DeferralRules::defers(
            $task->getType(),
            $task->getName(),
            $source->getExtension(),
            (int) $source->getProperty('width'),
            (int) $source->getProperty('height'),
            $source->getStorage()->getProcessingFolder($source)->hasFile($task->getTargetFileName()),
            null !== self::webRequest(),
            DeferralRules::hidesPartOfTheImage($task->getConfiguration()),
            NeutralPlaceholder::supports($task->getTargetFileExtension()),
        );
    }

    public function processTask(TaskInterface $task): void
    {
        $source = $task->getSourceFile();
        try {
            $dimension = ImageDimension::fromProcessingTask($task);
        } catch (ZeroImageDimensionException) {
            // canProcessTask() admitted only sources with both sides above 0.
            $dimension = new ImageDimension(max(1, (int) $source->getProperty('width')), max(1, (int) $source->getProperty('height')));
        }
        $standIn = $task->getTargetFile();
        if (DeferralRules::hidesPartOfTheImage($task->getConfiguration())) {
            // Never the original: it shows what the crop or mask leaves out.
            $standIn->setName(NeutralPlaceholder::nameFor($task->getTargetFileName()));
            $placeholder = NeutralPlaceholder::draw($dimension->getWidth(), $dimension->getHeight(), $task->getTargetFileExtension());
            $size = (int) filesize($placeholder);
            $standIn->updateWithLocalFile($placeholder);
        } else {
            $standIn->setUsesOriginalFile();
            $size = $source->getSize();
        }
        $standIn->updateProperties([
            'width' => $dimension->getWidth(),
            'height' => $dimension->getHeight(),
            'size' => $size,
            'checksum' => $task->getConfigurationChecksum(),
        ]);
        // Persisted here, not only by the FileProcessingService afterwards:
        // the ledger and the message need the uid. The service's own add()
        // then updates the same row.
        $this->processedFiles->add($standIn, $task);
        $uid = $standIn->getUid();
        if ($uid > 0 && $this->ledger->record($uid, self::pageOf(self::webRequest()), time())) {
            $this->bus->dispatch(new ProduceDeferredVariant($uid));
        }
        $task->setExecuted(true);
    }

    private static function webRequest(): ?ServerRequestInterface
    {
        $request = $GLOBALS['TYPO3_REQUEST'] ?? null;

        return $request instanceof ServerRequestInterface && null !== $request->getAttribute('applicationType')
            ? $request
            : null;
    }

    /**
     * The page being rendered, or 0 outside the frontend (backend views,
     * which no page cache holds).
     */
    public static function pageOf(?ServerRequestInterface $request): int
    {
        $page = $request?->getAttribute('frontend.page.information');
        if (\is_object($page) && method_exists($page, 'getId')) {
            return max(0, (int) $page->getId());
        }

        return 0;
    }
}
