<?php

declare(strict_types=1);

namespace App\Module\Milon\ViewModel;

use App\Module\Milon\Model\Milon;

/**
 * Class MilonViewModel.
 */
class MilonViewModel
{
    /**
     * @param Milon[] $models
     * @return self[]
     */
    public static function fromModels(array $models): array
    {
        $maxCurrentWeightPercentage = count($models) > 0
            ? max(array_map(fn(Milon $m) => 100.0 * $m->currentWeight / $m->expectedWeight, $models))
            : 0.0;

        return array_map(fn(Milon $m) => new self($m, $maxCurrentWeightPercentage), $models);
    }

    /**
     * @param Milon $model
     * @param float $maxCurrentWeightPercentage
     */
    public function __construct(Milon $model, float $maxCurrentWeightPercentage)
    {
        $this->currentWeight = $model->currentWeight;
        $this->expectedWeight = $model->expectedWeight;
        $this->name = $model->name;

        $this->currentWeightPercentage = 100.0 * $model->currentWeight / $model->expectedWeight;
        $this->currentWeightPercentageString = sprintf('%+d', round($this->currentWeightPercentage - 100.0));

        $percentageDifference = $maxCurrentWeightPercentage - $this->currentWeightPercentage;
        $this->cssClass = self::calculateCssClass($percentageDifference);

        $this->hasChanged = $model->lastChangeTimestamp > (time() - 6 * 3600);
    }

    /**
     * @param float $percentageDifference
     *
     * @return string
     */
    private static function calculateCssClass(float $percentageDifference): string
    {
        if ($percentageDifference > 30.0) {
            return 'value-fail';
        }

        if ($percentageDifference > 20.0) {
            return 'value-warn';
        }

        if ($percentageDifference > 10.0) {
            return 'value-ok';
        }

        return 'value-success';
    }

    /**
     *
     */
    public private(set) readonly string $cssClass;

    /**
     * @var int
     */
    public private(set) readonly int $currentWeight;

    /**
     * @var float
     */
    public private(set) readonly float $currentWeightPercentage;

    /**
     * @var string
     */
    public private(set) readonly string $currentWeightPercentageString;

    /**
     * @var float
     */
    public private(set) readonly float $expectedWeight;

    /**
     * @var bool
     */
    public private(set) readonly bool $hasChanged;

    /**
     * @var string
     */
    public private(set) readonly string $name;
}
