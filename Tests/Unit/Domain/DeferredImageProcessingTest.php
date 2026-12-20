<?php

declare(strict_types=1);

namespace Koh\Typo3Async\Tests\Unit\Domain;

use Koh\Typo3Async\Domain\AsyncMode;
use Koh\Typo3Async\Domain\DeferredImageProcessing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class DeferredImageProcessingTest extends TestCase
{
    protected function tearDown(): void
    {
        putenv(AsyncMode::ENVIRONMENT_VARIABLE);
        putenv(DeferredImageProcessing::ENVIRONMENT_VARIABLE);
    }

    #[Test]
    public function itIsOnOnlyWithItsOwnSwitchAndTheQueue(): void
    {
        putenv(DeferredImageProcessing::ENVIRONMENT_VARIABLE . '=1');
        putenv(AsyncMode::ENVIRONMENT_VARIABLE);
        self::assertFalse(DeferredImageProcessing::fromEnvironment()->isEnabled(), 'no consumer, no deferral');

        putenv(AsyncMode::ENVIRONMENT_VARIABLE . '=1');
        putenv(DeferredImageProcessing::ENVIRONMENT_VARIABLE);
        self::assertFalse(DeferredImageProcessing::fromEnvironment()->isEnabled(), 'the queue alone is not the switch');

        foreach (['0', 'true', ''] as $value) {
            putenv(DeferredImageProcessing::ENVIRONMENT_VARIABLE . '=' . $value);
            self::assertFalse(DeferredImageProcessing::fromEnvironment()->isEnabled(), var_export($value, true));
        }

        putenv(DeferredImageProcessing::ENVIRONMENT_VARIABLE . '=1');
        self::assertTrue(DeferredImageProcessing::fromEnvironment()->isEnabled());
    }
}
