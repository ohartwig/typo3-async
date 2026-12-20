<?php

declare(strict_types=1);

namespace Koh\Typo3Async\Presentation\Command;

use Koh\Typo3Async\Infrastructure\Image\DeferredVariantLedger;
use Koh\Typo3Async\Infrastructure\Image\ProduceDeferredVariant;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Messenger\MessageBusInterface;

/**
 * Sends the message for every stand-in that is still waiting after
 * --older-than seconds (default 600): a message that was parked, or lost
 * with a queue row, would otherwise leave the page on the original image.
 * The handler is idempotent, so sending one twice costs one lookup.
 */
#[AsCommand(name: 'koh-async:image-variants:requeue-deferred', description: 'Send the message again for image variants that are still waiting.')]
final class RequeueDeferredVariantsCommand extends Command
{
    public function __construct(
        private readonly DeferredVariantLedger $ledger,
        private readonly MessageBusInterface $bus,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('older-than', null, InputOption::VALUE_REQUIRED, 'Seconds a stand-in has waited', '600');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $olderThan = $input->getOption('older-than');
        if (!is_numeric($olderThan) || (int) $olderThan < 0) {
            $output->writeln('<error>--older-than takes a number of seconds.</error>');

            return Command::INVALID;
        }
        $uids = $this->ledger->notedBefore(time() - (int) $olderThan);
        foreach ($uids as $uid) {
            $this->bus->dispatch(new ProduceDeferredVariant($uid));
        }
        $output->writeln(\sprintf('%d waiting variant(s) sent again.', \count($uids)));

        return Command::SUCCESS;
    }
}
