<?php

declare(strict_types=1);

use Koh\Typo3Async\Domain\AsyncMode;
use Koh\Typo3Async\Domain\DeferredImageProcessing;
use Koh\Typo3Async\Infrastructure\Image\DeferredImageProcessor;
use Koh\Typo3Async\Infrastructure\Image\ProduceDeferredVariant;
use Koh\Typo3Async\Infrastructure\Image\BackfillImageVariants;
use Koh\Typo3Async\Infrastructure\Image\PregenerateImageVariants;
use Koh\Typo3Async\Infrastructure\Image\QueueCroppedReferences;
use Koh\Typo3Async\Infrastructure\Messenger\QueueClassAllowlist;
use Symfony\Component\Mailer\Messenger\SendEmailMessage;

defined('TYPO3') or exit;

// Route rendered mails to the `mail` queue and image variants to `images` --
// only when the environment says a consumer reads them (AsyncMode). Otherwise
// TYPO3's default `* => default` routing stays in force and everything is sent
// in the request, as before; image variants are then never queued at all.
if (AsyncMode::fromEnvironment()->isEnabled()) {
    $GLOBALS['TYPO3_CONF_VARS']['SYS']['messenger']['routing'][SendEmailMessage::class] = 'koh_async_mail';
    $GLOBALS['TYPO3_CONF_VARS']['SYS']['messenger']['routing'][PregenerateImageVariants::class] = 'koh_async_images';
    $GLOBALS['TYPO3_CONF_VARS']['SYS']['messenger']['routing'][BackfillImageVariants::class] = 'koh_async_images';
    // koh/content-provenance: the work that needs c2patool and exiftool
    // (Vaquita S10). By name, so this extension does not depend on it; a
    // route for a class nobody sends costs nothing.
    foreach (QueueClassAllowlist::PROVENANCE_MESSAGES as $message) {
        $GLOBALS['TYPO3_CONF_VARS']['SYS']['messenger']['routing'][$message] = 'koh_async_images';
    }
}

// A missing variant is left to the consumer (DeferredImageProcessor) only
// where the platform says the consumer also reads `images_urgent`: the web
// image may then have no ImageMagick at all. In front of every processor that
// would need it; after the SVG processor, which needs none.
if (DeferredImageProcessing::fromEnvironment()->isEnabled()) {
    $GLOBALS['TYPO3_CONF_VARS']['SYS']['messenger']['routing'][ProduceDeferredVariant::class] = 'koh_async_images_urgent';
    $GLOBALS['TYPO3_CONF_VARS']['SYS']['fal']['processors']['KohAsyncDeferredImageProcessor'] = [
        'className' => DeferredImageProcessor::class,
        'before' => ['LocalImageProcessor', 'DeferredBackendImageProcessor', 'OnlineMediaPreviewProcessor'],
        'after' => ['SvgImageProcessor'],
    ];
}

$GLOBALS['TYPO3_CONF_VARS']['SC_OPTIONS']['t3lib/class.t3lib_tcemain.php']['processDatamapClass']['koh_async'] = QueueCroppedReferences::class;
