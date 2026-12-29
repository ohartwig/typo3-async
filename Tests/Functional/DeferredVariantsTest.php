<?php

declare(strict_types=1);

namespace Koh\Typo3Async\Tests\Functional;

use Koh\Typo3Async\Domain\AsyncMode;
use Koh\Typo3Async\Domain\DeferredImageProcessing;
use Koh\Typo3Async\Infrastructure\Image\DeferredVariantLedger;
use Koh\Typo3Async\Infrastructure\Image\NeutralPlaceholder;
use Koh\Typo3Async\Infrastructure\Image\ProduceDeferredVariant;
use Koh\Typo3Async\Infrastructure\Messenger\WriteQueueMetrics;
use GuzzleHttp\Psr7\ServerRequest;
use PHPUnit\Framework\Attributes\Test;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Messenger\MessageBusInterface;
use TYPO3\CMS\Core\Cache\Backend\Typo3DatabaseBackend;
use TYPO3\CMS\Core\Cache\CacheManager;
use TYPO3\CMS\Core\Console\CommandRegistry;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Resource\File;
use TYPO3\CMS\Core\Resource\ProcessedFile;
use TYPO3\CMS\Core\Resource\StorageRepository;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * A request that meets a missing variant writes a stand-in (the original, or
 * a neutral placeholder for a variant that crops) and leaves the variant to
 * the consumer; the consumer replaces it and flushes the pages that
 * showed it. TYPO3's image processor is off here (GFX processor_enabled), so
 * no ImageMagick is needed: what is tested is who processes and when, and the
 * consumer's LocalImageProcessor then answers "use the original" like any
 * installation without a processor.
 */
final class DeferredVariantsTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = ['koh/typo3-async'];

    protected array $coreExtensionsToLoad = ['frontend'];

    protected bool $initializeDatabase = true;

    private const INSTRUCTIONS = ['width' => 100, 'height' => null, 'minWidth' => null, 'minHeight' => null, 'maxWidth' => null, 'maxHeight' => null, 'crop' => null];

    protected function setUp(): void
    {
        putenv(AsyncMode::ENVIRONMENT_VARIABLE . '=1');
        putenv(DeferredImageProcessing::ENVIRONMENT_VARIABLE . '=1');
        $this->configurationToUseInTestInstance = [
            'GFX' => ['processor_enabled' => false],
            // The testing framework gives `pages` a NullBackend; the flush is under test.
            'SYS' => ['caching' => ['cacheConfigurations' => ['pages' => ['backend' => Typo3DatabaseBackend::class]]]],
            'EXTENSIONS' => [
                'koh_async' => [
                    'imageProfiles' => '[]',
                    'learnImageProfiles' => 0,
                    'backfillOnProfileChange' => false,
                ],
            ],
        ];
        parent::setUp();
        $this->get(StorageRepository::class)->createLocalStorage('fileadmin', 'fileadmin/', 'relative', '', true);
    }

    protected function tearDown(): void
    {
        unset($GLOBALS['TYPO3_REQUEST']);
        putenv(AsyncMode::ENVIRONMENT_VARIABLE);
        putenv(DeferredImageProcessing::ENVIRONMENT_VARIABLE);
        parent::tearDown();
    }

    private function photo(): File
    {
        $image = imagecreatetruecolor(400, 300);
        self::assertNotFalse($image);
        $source = (string) tempnam(sys_get_temp_dir(), 'koh-async') . '.png';
        imagepng($image, $source);
        $storage = $this->get(StorageRepository::class)->getDefaultStorage();
        self::assertNotNull($storage);
        $storage->setEvaluatePermissions(false);
        $file = $storage->addFile($source, $storage->getRootLevelFolder(), 'photo.png');
        self::assertInstanceOf(File::class, $file);

        return $file;
    }

    /**
     * A frontend request rendering $page: what DeferredImageProcessor reads.
     * 1 is SystemEnvironmentBuilder::REQUESTTYPE_FE (internal to TYPO3); the
     * page information is read through getId() only.
     */
    private static function renderPage(int $page): void
    {
        $information = new class ($page) {
            public function __construct(private readonly int $id) {}

            public function getId(): int
            {
                return $this->id;
            }
        };
        $GLOBALS['TYPO3_REQUEST'] = (new ServerRequest('GET', 'https://example.org/'))
            ->withAttribute('applicationType', 1)
            ->withAttribute('frontend.page.information', $information);
    }

    /**
     * @param array<string, mixed> $where
     *
     * @return list<array<string, mixed>>
     */
    private function rows(string $table, array $where = []): array
    {
        return $this->get(ConnectionPool::class)->getConnectionForTable($table)
            ->select(['*'], $table, $where)->fetchAllAssociative();
    }

    private function consumeUrgent(): void
    {
        unset($GLOBALS['TYPO3_REQUEST']);
        $consume = new CommandTester($this->get(CommandRegistry::class)->get('messenger:consume'));
        $consume->execute(['receivers' => ['koh_async_images_urgent'], '--limit' => 1, '--time-limit' => 10]);
    }

    #[Test]
    public function aMissingVariantInARequestBecomesAStandInAndOneMessage(): void
    {
        $file = $this->photo();
        self::renderPage(7);

        $standIn = $file->process(ProcessedFile::CONTEXT_IMAGECROPSCALEMASK, self::INSTRUCTIONS);

        self::assertTrue($standIn->usesOriginalFile(), 'the page gets the original for now');
        self::assertSame(100, (int) $standIn->getProperty('width'), 'in the box of the variant');
        self::assertSame(75, (int) $standIn->getProperty('height'));
        self::assertSame($file->getPublicUrl(), $standIn->getPublicUrl());
        self::assertCount(1, $this->rows('sys_messenger_messages', ['queue_name' => 'images_urgent']), 'queued in `images_urgent`');
        self::assertCount(1, $this->rows(DeferredVariantLedger::TABLE, ['processedfile' => $standIn->getUid(), 'page' => 7]));

        // The next page finds the stand-in as processed: no second message,
        // but the page is noted so it is flushed too.
        self::renderPage(9);
        $again = $file->process(ProcessedFile::CONTEXT_IMAGECROPSCALEMASK, self::INSTRUCTIONS);

        self::assertSame($standIn->getUid(), $again->getUid());
        self::assertCount(1, $this->rows('sys_messenger_messages', ['queue_name' => 'images_urgent']), 'still one message');
        self::assertSame([7, 9], $this->get(DeferredVariantLedger::class)->pagesOf($standIn->getUid()));
    }

    #[Test]
    public function theConsumerReplacesTheStandInAndFlushesThePages(): void
    {
        $file = $this->photo();
        self::renderPage(7);
        $standIn = $file->process(ProcessedFile::CONTEXT_IMAGECROPSCALEMASK, self::INSTRUCTIONS);
        $pages = $this->get(CacheManager::class)->getCache('pages');
        $pages->set('page-7', 'cached html', ['pageId_7']);
        $pages->set('page-8', 'cached html', ['pageId_8']);
        self::assertTrue($pages->has('page-7') && $pages->has('page-8'), 'cached before');

        $this->consumeUrgent();

        self::assertSame([], $this->rows('sys_messenger_messages', ['queue_name' => 'images_urgent']), 'taken off the queue');
        self::assertSame([], $this->rows('sys_file_processedfile', ['uid' => $standIn->getUid()]), 'the stand-in is gone');
        self::assertCount(1, $this->rows('sys_file_processedfile', ['original' => $file->getUid()]), 'replaced by what the consumer made');
        self::assertSame([], $this->rows(DeferredVariantLedger::TABLE), 'nothing waits any more');
        self::assertFalse($pages->has('page-7'), 'the page that showed the stand-in is flushed');
        self::assertTrue($pages->has('page-8'), 'others are not');
    }

    #[Test]
    public function withoutAWebRequestTheVariantIsMadeAtOnce(): void
    {
        $file = $this->photo();
        unset($GLOBALS['TYPO3_REQUEST']);

        $file->process(ProcessedFile::CONTEXT_IMAGECROPSCALEMASK, self::INSTRUCTIONS);

        self::assertSame([], $this->rows('sys_messenger_messages', ['queue_name' => 'images_urgent']));
        self::assertSame([], $this->rows(DeferredVariantLedger::TABLE));
    }

    #[Test]
    public function aVariantThatCropsGetsANeutralPlaceholderNotTheOriginal(): void
    {
        $file = $this->photo();
        self::renderPage(7);

        $standIn = $file->process(ProcessedFile::CONTEXT_IMAGECROPSCALEMASK, ['width' => '100c', 'height' => '50c', 'crop' => null]);

        self::assertFalse($standIn->usesOriginalFile(), 'never the original: it shows what the crop cuts away');
        self::assertNotSame($file->getPublicUrl(), $standIn->getPublicUrl());
        self::assertTrue(NeutralPlaceholder::isPlaceholderName($standIn->getName()), 'a name of its own, so no cache keeps it for the variant');
        self::assertSame(100, (int) $standIn->getProperty('width'));
        self::assertSame(50, (int) $standIn->getProperty('height'));
        $local = $standIn->getForLocalProcessing(false);
        $size = getimagesize($local);
        self::assertIsArray($size);
        self::assertSame([100, 50, 'image/png'], [$size[0], $size[1], $size['mime']]);
        $image = imagecreatefrompng($local);
        self::assertNotFalse($image);
        self::assertSame(0xE6E6E6, imagecolorat($image, 50, 25) & 0xFFFFFF, 'neutral grey');
        self::assertCount(1, $this->rows('sys_messenger_messages', ['queue_name' => 'images_urgent']));
        self::assertCount(1, $this->rows(DeferredVariantLedger::TABLE, ['processedfile' => $standIn->getUid(), 'page' => 7]));

        // The next page is noted as well.
        self::renderPage(9);
        $again = $file->process(ProcessedFile::CONTEXT_IMAGECROPSCALEMASK, ['width' => '100c', 'height' => '50c', 'crop' => null]);
        self::assertSame($standIn->getUid(), $again->getUid());
        self::assertSame([7, 9], $this->get(DeferredVariantLedger::class)->pagesOf($standIn->getUid()));
    }

    #[Test]
    public function theConsumerReplacesThePlaceholderAndDeletesItsFile(): void
    {
        $file = $this->photo();
        self::renderPage(7);
        $standIn = $file->process(ProcessedFile::CONTEXT_IMAGECROPSCALEMASK, ['width' => '100c', 'height' => '50c', 'crop' => null]);
        $identifier = $standIn->getIdentifier();
        $storage = $file->getStorage();
        self::assertTrue($storage->hasFile($identifier));

        $this->consumeUrgent();

        self::assertSame([], $this->rows('sys_file_processedfile', ['uid' => $standIn->getUid()]), 'the stand-in is gone');
        self::assertFalse($storage->hasFile($identifier), 'and its file');
        self::assertSame([], $this->rows(DeferredVariantLedger::TABLE), 'nothing waits any more');
        $rows = $this->rows('sys_file_processedfile', ['original' => $file->getUid()]);
        self::assertCount(1, $rows, 'replaced by what the consumer made');
        self::assertFalse(NeutralPlaceholder::isPlaceholderName((string) $rows[0]['name']));
    }

    #[Test]
    public function aMessageForAStandInThatIsDoneDoesNothing(): void
    {
        $this->get(MessageBusInterface::class)->dispatch(new ProduceDeferredVariant(4711));

        $this->consumeUrgent();

        self::assertSame([], $this->rows('sys_messenger_messages', ['queue_name' => 'images_urgent']));
    }

    #[Test]
    public function aStandInRemovedMeanwhileIsForgotten(): void
    {
        $this->get(ConnectionPool::class)->getConnectionForTable(DeferredVariantLedger::TABLE)
            ->insert(DeferredVariantLedger::TABLE, ['processedfile' => 4712, 'page' => 7, 'crdate' => time()]);
        $this->get(MessageBusInterface::class)->dispatch(new ProduceDeferredVariant(4712));

        $this->consumeUrgent();

        self::assertSame([], $this->rows(DeferredVariantLedger::TABLE), 'nothing left to wait for');
        self::assertSame([], $this->rows('sys_messenger_messages', ['queue_name' => 'failed']), 'and no failure');
    }

    #[Test]
    public function aRowThatIsNoStandInAnyMoreIsLeftAlone(): void
    {
        $file = $this->photo();
        self::renderPage(7);
        $standIn = $file->process(ProcessedFile::CONTEXT_IMAGECROPSCALEMASK, self::INSTRUCTIONS);
        // Something made the variant in between: the row now names a file of its own.
        $this->get(ConnectionPool::class)->getConnectionForTable('sys_file_processedfile')
            ->update('sys_file_processedfile', ['identifier' => '/_processed_/photo_variant.png'], ['uid' => $standIn->getUid()]);

        $this->consumeUrgent();

        self::assertCount(1, $this->rows('sys_file_processedfile', ['uid' => $standIn->getUid()]), 'not removed');
        self::assertSame([], $this->rows(DeferredVariantLedger::TABLE));
    }

    #[Test]
    public function aStandInThatWaitsTooLongIsSentAgainAndCounted(): void
    {
        $this->get(ConnectionPool::class)->getConnectionForTable(DeferredVariantLedger::TABLE)
            ->insert(DeferredVariantLedger::TABLE, ['processedfile' => 5, 'page' => 7, 'crdate' => time() - 3600]);

        $metrics = (string) tempnam(sys_get_temp_dir(), 'koh-async-metrics');
        $this->get(WriteQueueMetrics::class)->write($metrics, time());
        self::assertStringContainsString("koh_async_deferred_variants 1\n", (string) file_get_contents($metrics));

        $requeue = new CommandTester($this->get(CommandRegistry::class)->get('koh-async:image-variants:requeue-deferred'));
        $requeue->execute([]);

        self::assertSame(0, $requeue->getStatusCode());
        self::assertCount(1, $this->rows('sys_messenger_messages', ['queue_name' => 'images_urgent']));

        $requeue->execute(['--older-than' => 'soon']);
        self::assertSame(2, $requeue->getStatusCode(), 'refused');
    }
}
