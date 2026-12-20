<?php

declare(strict_types=1);

namespace Koh\Typo3Async\Tests\Unit\Infrastructure\Image;

use Koh\Typo3Async\Infrastructure\Image\DeferredImageProcessor;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use GuzzleHttp\Psr7\ServerRequest;

final class DeferredImageProcessorTest extends TestCase
{
    #[Test]
    public function thePageIsTheOneTheFrontendRenders(): void
    {
        $page = new class {
            public function getId(): int
            {
                return 42;
            }
        };
        $request = (new ServerRequest('GET', 'https://example.org/'))->withAttribute('frontend.page.information', $page);

        self::assertSame(42, DeferredImageProcessor::pageOf($request));
    }

    #[Test]
    public function outsideTheFrontendThePageIsZero(): void
    {
        self::assertSame(0, DeferredImageProcessor::pageOf(null), 'no request');
        self::assertSame(0, DeferredImageProcessor::pageOf(new ServerRequest('GET', 'https://example.org/typo3/')), 'a backend view');
        self::assertSame(0, DeferredImageProcessor::pageOf((new ServerRequest('GET', 'https://example.org/'))->withAttribute('frontend.page.information', 'not a page')));
    }
}
