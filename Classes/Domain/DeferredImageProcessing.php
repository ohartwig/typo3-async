<?php

declare(strict_types=1);

namespace Koh\Typo3Async\Domain;

/**
 * Whether a request may leave a missing image variant to the consumer.
 *
 * Off unless the environment says KOH_ASYNC_DEFERRED_IMAGES=1, and never
 * without AsyncMode: the variant goes to the `images_urgent` queue, and a
 * queue nobody reads keeps the request on the original image for good. The
 * platform sets the variable together with a consumer that reads that queue,
 * which is also the precondition for a web image without ImageMagick.
 */
final class DeferredImageProcessing
{
    public const ENVIRONMENT_VARIABLE = 'KOH_ASYNC_DEFERRED_IMAGES';

    public function __construct(private readonly bool $enabled) {}

    public static function fromEnvironment(): self
    {
        return new self(
            AsyncMode::fromEnvironment()->isEnabled()
            && '1' === getenv(self::ENVIRONMENT_VARIABLE),
        );
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }
}
