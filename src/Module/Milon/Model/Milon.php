<?php

declare(strict_types=1);

namespace App\Module\Milon\Model;

use App\Repository\MilonModelTrait;

/**
 * Milon model.
 */
class Milon
{
    use MilonModelTrait;

    /**
     * @param string $name
     * @param float  $expectedWeight
     * @param int    $currentWeight
     * @param int    $lastChangeTimestamp
     *
     * @return self
     */
    public static function build(
        string $name,
        float $expectedWeight,
        int $currentWeight,
        int $lastChangeTimestamp,
    ): self {
        return new self(
            id: 0,
            name: $name,
            expectedWeight: $expectedWeight,
            currentWeight: $currentWeight,
            lastChangeTimestamp: $lastChangeTimestamp,
        );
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
     * Remove.
     */
    public function remove(): void
    {
        $this->delete();
    }

    /**
     * @param int $id
     *
     * @return self|null
     */
    public static function loadById(int $id): ?self
    {
        return self::selectById($id);
    }

    /**
     * @return self[]
     */
    public static function loadAll(): array
    {
        return self::selectManyByRawQuery('ORDER BY Id');
    }

    /**
     * @param array{'Id': int, 'Name': string, 'ExpectedWeight': float, 'CurrentWeight': int, 'LastChangeTimestamp': int} $row The row.
     *
     * @return self
     */
    protected static function fromRow(array $row): self
    {
        return new self(
            id: $row['Id'],
            name: $row['Name'],
            expectedWeight: $row['ExpectedWeight'],
            currentWeight: $row['CurrentWeight'],
            lastChangeTimestamp: $row['LastChangeTimestamp'],
        );
    }

    /**
     * @param Milon $model The model.
     *
     * @return array{'Id': int, 'Name': string, 'ExpectedWeight': float, 'CurrentWeight': int, 'LastChangeTimestamp': int} The row.
     *
     * @disregard P1038
     */
    protected static function toRow(self $model): array
    {
        return [
            'Id'                  => $model->id,
            'Name'                => $model->name,
            'ExpectedWeight'      => $model->expectedWeight,
            'CurrentWeight'       => $model->currentWeight,
            'LastChangeTimestamp' => $model->lastChangeTimestamp,
        ];
    }

    /**
     * @param int $id
     */
    protected function onUpdateId(int $id): void
    {
        $this->id = $id;
    }

    /**
     * @param int    $id
     * @param string $name
     * @param float  $expectedWeight
     * @param int    $currentWeight
     * @param int    $lastChangeTimestamp
     */
    private function __construct(
        public private(set) int $id,
        public private(set) readonly string $name,
        public private(set) readonly float $expectedWeight,
        public int $currentWeight,
        public int $lastChangeTimestamp,
    ) {}
}
