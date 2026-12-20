<?php

declare(strict_types=1);

namespace App\Module\DailyQuote\Model;

use App\Repository\DailyQuoteModelTrait;
use DateTimeImmutable;
use Override;

/**
 * Class Daily Quote.
 */
class DailyQuote
{
    use DailyQuoteModelTrait;

    /**
     * @param DateTimeImmutable $date
     * @param string            $text
     * @param string            $author
     *
     * @return self
     */
    public static function build(DateTimeImmutable $date, string $text, string $author): self
    {
        return new self(
            id: 0,
            date: $date,
            text: $text,
            author: $author,
        );
    }

    /**
     * @param DateTimeImmutable $date
     *
     * @return self|null
     */
    public static function loadByDate(DateTimeImmutable $date): ?self
    {
        return self::selectByDate($date);
    }

    /**
     * @return self
     */
    public static function loadOldest(): self
    {
        return self::selectOneByRawQuery('ORDER BY Date');
    }

    /**
     * @return self
     */
    public function create(): self
    {
        return $this->insert();
    }

    /**
     * @return self
     */
    public function save(): self
    {
        return $this->update();
    }

    /**
     * Remove
     */
    public function remove(): void
    {
        $this->delete();
    }

    /**
     * @param array{'Id': int, 'Date': DateTimeImmutable, 'Text': string, 'Author': string} $row The row.
     *
     * @return self
     */
    protected static function fromRow(array $row): self
    {
        return new self(
            id: $row['Id'],
            date: $row['Date'],
            text: $row['Text'],
            author: $row['Author'],
        );
    }

    /**
     * @param DailyQuote $model
     *
     * @return array{'Id': int, 'Date': DateTimeImmutable, 'Text': string, 'Author': string} The row.
     *
     * @disregard P1038
     */
    protected static function toRow(self $model): array
    {
        return [
            'Id'     => $model->id,
            'Date'   => $model->date,
            'Text'   => $model->text,
            'Author' => $model->author,
        ];
    }

    #[Override]
    protected function onUpdateId(int $id): void
    {
        $this->id = $id;
    }

    /**
     * @param int               $id
     * @param DateTimeImmutable $date
     * @param string            $text
     * @param string            $author
     */
    private function __construct(
        public private(set) int $id,
        public DateTimeImmutable $date,
        public private(set) readonly string $text,
        public private(set) readonly string $author,
    ) {
        // Empty
    }
}
