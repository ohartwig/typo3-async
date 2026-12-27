# koh/typo3-async

Asynchronous TYPO3 work over Symfony Messenger. A mail leaves the request:
it is rendered where it was written, put on a queue, and sent by a consumer —
with three retries and a failure queue, so a slow or unreachable mail server
neither holds a form submit nor loses the mail.

Off by default. Nothing changes until the environment says `MESSENGER_ASYNC=1`.

## Why the switch is an environment variable

A queue nobody reads does not delay a message, it keeps it. So async mode may
only be on where a consumer runs, and the two are switched together by the
platform that starts the consumer — never by code that cannot see whether a
consumer exists.

## What it does

| Part | Role |
|---|---|
| `AsyncMailer` | Decorates TYPO3's `MailerInterface`. Async mode on: renders a `FluidEmail` in the request, copies it into a plain `Email` and dispatches a `SendEmailMessage`. Off: the inner mailer, call for call. |
| `SendEmailHandler` | Runs in the consumer and sends through the *inner* mailer, with TYPO3's own events and transport. |
| `koh_async_mail` | Doctrine transport, queue `mail` in `sys_messenger_messages`. |
| `QueueImageVariants`, `QueueCroppedReferences` | An image uploaded or replaced, or a file reference saved with a crop, queues `PregenerateImageVariants` -- the uid only. |
| `PregenerateImageVariantsHandler` | Runs in the consumer and produces the configured variants through `File::process()`, the call Fluid's `ImageViewHelper` ends in, so the page finds them ready. |
| `koh_async_images` | Doctrine transport, queue `images`. |
| `DeferredImageProcessor` | Only with `KOH_ASYNC_DEFERRED_IMAGES=1`: a variant missing in a web request becomes a stand-in (the original, in the variant's box) and one `ProduceDeferredVariant` to `koh_async_images_urgent`. See [Deferred variants](#deferred-variants-fewer-image-programs-in-the-request). |
| `ProduceDeferredVariantHandler` | Runs in the consumer: replaces the stand-in with the variant, flushes the pages that showed it (`pageId_<uid>`) and dispatches `DeferredVariantProduced` for an edge cache. |
| `koh_async_images_urgent` | Doctrine transport, queue `images_urgent`: variants a page is waiting for. Retries like `koh_async_cache`. |
| `koh_async_cache` | Doctrine transport, queue `cache`, for other extensions (see [Queueing work of your own](#queueing-work-of-your-own)). Nothing here routes to it. |
| `RecordFailureReason`, `RetryFailedMessage`, `ParkFailedMessage` | The failure path TYPO3 does not register on its own: the exception is recorded, the message retried three times (30 s, 60 s, 120 s, with jitter), then moved to `koh_async_failed` (queue `failed`) instead of being dropped. `koh_async_cache` retries sooner: 5 s, 15 s, 45 s. |

## Running it

```bash
# where the consumer runs, and only there
MESSENGER_ASYNC=1 vendor/bin/typo3 messenger:consume koh_async_mail koh_async_images koh_async_cache --time-limit=3600 --memory-limit=256M
```

A consumer started with fewer receivers keeps working; it just does not read
the queues it does not name. List `koh_async_cache` only from the release
that ships it (the first after 1.4.8): `messenger:consume` refuses a receiver it does not know,
and the consumer would not start.

The web pods need `MESSENGER_ASYNC=1` too, or they keep sending in the
request. Parked messages (failure queue, after three attempts):

```bash
vendor/bin/typo3 messenger:failed:show            # list; -v shows the exception
vendor/bin/typo3 koh-async:failed:retry --all     # back into their queue
vendor/bin/typo3 messenger:failed:remove <id> --force
```

`koh-async:failed:retry` returns a message to the queue it came from as a new
message; the consumer then handles it with the usual retries. Symfony's
`messenger:failed:retry` is deliberately not registered: it would handle the
message outside TYPO3's retry and failure listeners.

A parked message is the whole message: a mail with its recipients, body and
attachments (a password-reset link, a form submitter's data), or an image
job. It is readable to anyone with database access, and `messenger:failed:show
-v` prints it. So parked messages are not kept for ever: `koh-async:failed:prune`
removes those parked longer than the retention, 14 days by default, and is
meant for the scheduler -- register it there (or run it from cron) on every
installation with a consumer:

```bash
vendor/bin/typo3 koh-async:failed:prune             # older than failedRetentionDays
vendor/bin/typo3 koh-async:failed:prune --dry-run   # count only
vendor/bin/typo3 koh-async:failed:prune --days 3
```

```php
// days a parked message is kept; default 14, 0 keeps everything
$GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['koh_async']['failedRetentionDays'] = 14;
```

## Image variants

After an upload, a replace or a saved crop, the consumer produces the sizes
the site's templates request -- so the first visitor finds them instead of
waiting for ImageMagick. Nothing to configure: the sizes are **learned** from
what the site has already rendered.

- TYPO3 keeps the instruction array of every processed file in
  `sys_file_processedfile`, keys in the order the template built them. That
  order matters: TYPO3 finds a processed file again by a checksum over the
  array, so `{"width":640}` and `{"width":640,"height":null}` are two
  variants. Learned arrays are copied, never rebuilt.
- A configuration requested for at least 10 % of the originals (and at least
  three) is produced for every new upload.
- A crop is learned as the name of its crop variant (`hero`, `xs`, ...): the
  stored area is compared with the variants saved on the file's references.
  The area itself is computed per reference when its crop is saved, so two
  content elements with different crops each get their own image.
- What the consumer made itself is noted in `tx_kohasync_pregenerated` and is
  no evidence: a size a template stops requesting drops out instead of
  confirming itself with every upload. After a template redesign, "Remove
  processed files" in the maintenance module starts the evidence afresh.
- The consumer re-learns hourly.

What it would produce right now:

```bash
vendor/bin/typo3 koh-async:image-profiles:suggest -v
```

Settings, in `config/system/additional.php`, all optional:

```php
// percent of originals; default 10, 0 switches learning off
$GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['koh_async']['learnImageProfiles'] = 10;
// produced in addition, as PHP array or JSON string; a string `crop` names
// the crop variant
$GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['koh_async']['imageProfiles'] = [
    ['width' => 1280, 'height' => null, 'minWidth' => null, 'minHeight' => null, 'maxWidth' => null, 'maxHeight' => null, 'crop' => 'hero'],
];
```

Not every upload is queued. An image is worth the consumer's time when a
template will render it, which is what an editor's upload is for; a frontend
form that saves into FAL fires the same event, and producing every learned
size of a stranger's image would be work nobody asked for -- on the worker
that also delivers the mail. So, by default:

- only uploads made from the backend, or by an authenticated backend user
  (the DataHandler, a CLI import), are queued;
- an image larger than 50 megapixels is left to the first view and logged.

```php
// queue uploads made outside the backend too; default false
$GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['koh_async']['queueFrontendUploads'] = true;
// largest source image still queued, in megapixels; default 50, 0 = no limit
$GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['koh_async']['maxUploadMegapixels'] = 50;
```

The consumer must read `koh_async_images` (see Running it) -- otherwise the
messages wait in the queue.

### Images uploaded before the profiles changed

An upload is prepared with the profiles of its moment. When a template later
asks for something new -- another width, AVIF beside WebP -- every image
uploaded before is rendered with the new instructions by the first visitor of
each page, in the request. On an S3 storage such a render took 1.4 s median
and 7 s p95 (measured 2026-11-13), against 0.2 s for the same page without it.

A **backfill pass** moves that work to the consumer. It covers every image in
use -- a live, undeleted file reference to an image that is not missing and
within `maxUploadMegapixels` -- and, for references with a crop, the cropped
variants. Variants that already exist cost one lookup each.

- The consumer starts a pass by itself when it starts (hourly) and the
  profiles differ from those of the last pass: a template change is followed
  within about two hours of the first renders that taught the learner.
- A pass queues 50 images, then a message for the next 50 at the end of the
  queue. The `images` queue never holds more than a batch, so uploads and
  crops wait at most for one, and the backlog alert stays quiet.
- A newer pass replaces an older one; the older stops at its next batch.

By hand, for what the consumer cannot see (a GFX setting such as
`avif_quality`, a storage moved, processed files removed):

```bash
vendor/bin/typo3 koh-async:image-variants:backfill          # only if the profiles changed
vendor/bin/typo3 koh-async:image-variants:backfill --force  # always
```

```php
// start a pass when the consumer finds the profiles changed; default true
$GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['koh_async']['backfillOnProfileChange'] = true;
```

### Deferred variants: fewer image programs in the request

Off by default. With `KOH_ASYNC_DEFERRED_IMAGES=1` (and `MESSENGER_ASYNC=1`) a
web request makes no image variant that only scales the image:

- A page meets a variant that is not there: the request writes a stand-in,
  the processed-file record TYPO3 writes for "use the original", with the
  variant's width and height, so the layout does not move. The browser scales
  the original into that box. One message per variant goes to
  `images_urgent`.
- Later requests find the stand-in as processed and do not queue again. Each
  further page that renders it is noted, so it is flushed too.
- The consumer makes the variant with the stand-in's own instructions, removes
  the stand-in, flushes the TYPO3 page cache of every page that showed it and
  dispatches `DeferredVariantProduced(processedFileUid, pageUids)`. Whatever
  caches those pages further out (an edge cache) listens there.
- Backend previews go the same way: the backend shows the original, scaled,
  until the preview exists.
- A variant that hides part of the image is never deferred: a crop area, a
  mask, or a width or height with `c` (crop to the box). The stand-in is the
  whole original, so until the consumer is done the page, and any edge cache
  in front of it, would show what the editor cut away. Those variants are
  made in the request as before, so the web image still needs ImageMagick
  (or GraphicsMagick) for them. Pregenerated variants
  (`koh_async_images`) usually have them ready before a page asks.

The consumer must read `images_urgent`, and first:

```bash
MESSENGER_ASYNC=1 KOH_ASYNC_DEFERRED_IMAGES=1 vendor/bin/typo3 messenger:consume \
  koh_async_images_urgent koh_async_mail koh_async_images koh_async_cache --time-limit=3600
```

Messenger reads its receivers in the order given, so a waiting page goes before
a backfill of hundreds of variants. Set the variable on the web pods and the
consumer together, never on the web pods alone: without a consumer reading
`images_urgent`, pages stay on the original image.

A stand-in that is still waiting after ten minutes (a parked or lost
message) is sent again by:

```bash
vendor/bin/typo3 koh-async:image-variants:requeue-deferred --older-than=600
```

A variant made this way counts as evidence for the learner, like one made in a
request: a template asked for it.

### Run the images queue on its own consumer

One worker reading both queues handles a message to its end before it polls
again: a slow or failing image holds the mail behind it through three retries
and their delays. Where image work is more than occasional, give each queue
its own consumer:

```bash
MESSENGER_ASYNC=1 vendor/bin/typo3 messenger:consume koh_async_mail --time-limit=3600 --memory-limit=256M
MESSENGER_ASYNC=1 vendor/bin/typo3 messenger:consume koh_async_images --time-limit=3600 --memory-limit=512M
```

Both write the queue figures (see below); on a platform that runs the
consumer as a deployment, that is a second deployment or a second container
with the second receiver name.

## Queueing work of your own

`koh_async_cache` (queue `cache`) is a transport for other extensions:
short, idempotent work that should leave the editor's request, such as
purging an edge cache after a save. This extension routes nothing to it.
Retries come sooner than on the other queues (5 s, 15 s, 45 s), then the
message is parked in `failed` like any other.

Another extension routes a message there from its `ext_localconf.php`, under
the same condition this extension routes its own -- a consumer reads the
queue only where `MESSENGER_ASYNC=1` -- and only when the installed release
has the transport. Routing to a transport the container does not know fails
every dispatch, so check the constant, not just the extension:

```php
use Koh\Typo3Async\Domain\AsyncMode;
use Koh\Typo3Async\Infrastructure\Messenger\Transports;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

if (ExtensionManagementUtility::isLoaded('koh_async')
    && \defined(Transports::class . '::CACHE')
    && AsyncMode::fromEnvironment()->isEnabled()
) {
    $GLOBALS['TYPO3_CONF_VARS']['SYS']['messenger']['routing'][\Vendor\Site\Message\PurgeSomething::class] = Transports::CACHE;
}
```

The consumer decodes only allowed classes (next section), so the message
class must be on the list as well -- in the consumer, which is where the row
is read. Add it whenever the extension is installed, not only when you
route: the consumer may run with different switches than the web pods, and
a refused row stops it. The message's handler (`#[AsMessageHandler]`) runs in
the consumer when the message is queued, and in the request when it is not:
TYPO3's default routing `* => default` is synchronous.

A message carries only scalars and arrays of them, never a service, a
request or a record object: it is serialized into the database and read back
in another process, and every class in it has to be on the list.

## The queue is a trust boundary

A queued message is a serialized PHP object in `sys_messenger_messages`, and
the consumer turns it back into objects every second. TYPO3's own serializer
allows every class when it does so; this extension's transports use one that
decodes only the classes a message here is made of -- the two message types,
Symfony's envelope and stamps, a mail with its parts and header dates, the
flattened exception on a parked message. A row made of anything else is
refused before any of its objects exists, with the class names in the error;
the Doctrine transport removes the row and the consumer stops, which the
platform answers with a restart.

That is the boundary stated plainly: whoever can write that table can still
make the consumer drop a row and restart, but no longer choose which classes
it instantiates. A write to the database is a serious thing on any TYPO3
site; before this extension it was not a code path into a worker process.

A message of your own, routed to one of these transports, needs its class on
the list:

```php
// further class-name prefixes a queued message may contain; default none
$GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['koh_async']['messageClassPrefixes'] = ['Vendor\\Site\\Messenger\\'];
// or one class exactly: an entry without a trailing backslash matches only itself
$GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['koh_async']['messageClassPrefixes'][] = \Vendor\Site\Message\PurgeSomething::class;
```

The wire format is unchanged, so messages queued before an update decode as
before.

## Queue figures for monitoring

Where `KOH_ASYNC_METRICS_FILE` names a file, the consumer writes the queue
figures there from its worker loop, at most every 15 seconds:

```
koh_async_queue_messages{queue="mail"} 0
koh_async_queue_oldest_age_seconds{queue="mail"} 0
koh_async_metrics_timestamp_seconds 1790960000
```

With deferred variants on, two more figures: `koh_async_deferred_variants`
(stand-ins the consumer has not replaced yet) and
`koh_async_deferred_oldest_age_seconds` (how long the oldest has waited). Both
are always written, zeros included.

`oldest_age_seconds` counts only messages that are due -- a retry waiting
for its delay is not overdue. The timestamp comes from the loop itself, so
one that stops moving means the consumer hangs, which a process probe does
not see. A sidecar serves the file to Prometheus without TYPO3 or database
access:

```bash
php -S 0.0.0.0:9106 vendor/koh/typo3-async/Resources/Private/Php/serve-metrics.php
```

## Requirements

TYPO3 14.3, PHP 8.3 or later.

## License

MIT, see [LICENSE](LICENSE).
