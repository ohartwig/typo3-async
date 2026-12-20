<?php

declare(strict_types=1);

namespace Koh\Typo3Async\Infrastructure\Image;

use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;

/**
 * The stand-ins a request left for the consumer, and the pages that showed
 * them (see ext_tables.sql). One row per stand-in and page.
 *
 * The consumer forgets a stand-in once the variant is made. A row that stays
 * is a variant still missing: the queue figures count them and the requeue
 * command sends them again.
 */
final class DeferredVariantLedger
{
    public const TABLE = 'tx_kohasync_deferred';

    public function __construct(private readonly ConnectionPool $connectionPool) {}

    /**
     * Notes a stand-in and the page that showed it. Returns true when the
     * stand-in was not known before, i.e. when its message still has to go.
     */
    public function record(int $processedFileUid, int $pageUid, int $now): bool
    {
        $connection = $this->connection();
        $known = $connection->count('*', self::TABLE, ['processedfile' => $processedFileUid]);
        $onPage = $known > 0
            && $connection->count('*', self::TABLE, ['processedfile' => $processedFileUid, 'page' => $pageUid]) > 0;
        if (!$onPage) {
            $connection->insert(self::TABLE, ['processedfile' => $processedFileUid, 'page' => $pageUid, 'crdate' => $now]);
        }

        return 0 === $known;
    }

    /**
     * Notes one more page for a stand-in the ledger already knows. Does
     * nothing for a processed file that is not a waiting stand-in.
     */
    public function alsoShownOn(int $processedFileUid, int $pageUid, int $now): void
    {
        $connection = $this->connection();
        if (0 === $connection->count('*', self::TABLE, ['processedfile' => $processedFileUid])
            || $connection->count('*', self::TABLE, ['processedfile' => $processedFileUid, 'page' => $pageUid]) > 0) {
            return;
        }
        $connection->insert(self::TABLE, ['processedfile' => $processedFileUid, 'page' => $pageUid, 'crdate' => $now]);
    }

    /**
     * @return list<int>
     */
    public function pagesOf(int $processedFileUid): array
    {
        $pages = $this->connection()
            ->select(['page'], self::TABLE, ['processedfile' => $processedFileUid])
            ->fetchFirstColumn();

        return array_values(array_unique(array_map(intval(...), $pages)));
    }

    public function forget(int $processedFileUid): void
    {
        $this->connection()->delete(self::TABLE, ['processedfile' => $processedFileUid]);
    }

    /**
     * Stand-ins noted before $before, oldest first.
     *
     * @return list<int>
     */
    public function notedBefore(int $before): array
    {
        $queryBuilder = $this->connection()->createQueryBuilder();
        $uids = $queryBuilder
            ->select('processedfile')
            ->from(self::TABLE)
            ->where($queryBuilder->expr()->lt('crdate', $queryBuilder->createNamedParameter($before, Connection::PARAM_INT)))
            ->groupBy('processedfile')
            ->orderBy('processedfile')
            ->executeQuery()
            ->fetchFirstColumn();

        return array_map(intval(...), $uids);
    }

    /**
     * @return array{count: int, oldest: int|null}
     */
    public function figures(): array
    {
        $row = $this->connection()
            ->executeQuery('SELECT COUNT(DISTINCT processedfile) AS standins, MIN(crdate) AS oldest FROM ' . self::TABLE)
            ->fetchAssociative();

        return [
            'count' => (int) ($row['standins'] ?? 0),
            'oldest' => isset($row['oldest']) ? (int) $row['oldest'] : null,
        ];
    }

    private function connection(): Connection
    {
        return $this->connectionPool->getConnectionForTable(self::TABLE);
    }
}
