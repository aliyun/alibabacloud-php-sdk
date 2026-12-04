<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetAutoMvUtilityByProjectResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var int
     */
    public $count;

    /**
     * @var string
     */
    public $date;

    /**
     * @var float
     */
    public $savedCalculation;

    /**
     * @var float
     */
    public $savedCalculationPrice;

    /**
     * @var string
     */
    public $savedCalculationPriceUnit;

    /**
     * @var string
     */
    public $savedCalculationUnit;

    /**
     * @var float
     */
    public $savedCu;

    /**
     * @var float
     */
    public $savedTime;

    /**
     * @var float
     */
    public $usedStorage;

    /**
     * @var string
     */
    public $usedStorageUnit;
    protected $_name = [
        'count' => 'count',
        'date' => 'date',
        'savedCalculation' => 'savedCalculation',
        'savedCalculationPrice' => 'savedCalculationPrice',
        'savedCalculationPriceUnit' => 'savedCalculationPriceUnit',
        'savedCalculationUnit' => 'savedCalculationUnit',
        'savedCu' => 'savedCu',
        'savedTime' => 'savedTime',
        'usedStorage' => 'usedStorage',
        'usedStorageUnit' => 'usedStorageUnit',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->count) {
            $res['count'] = $this->count;
        }

        if (null !== $this->date) {
            $res['date'] = $this->date;
        }

        if (null !== $this->savedCalculation) {
            $res['savedCalculation'] = $this->savedCalculation;
        }

        if (null !== $this->savedCalculationPrice) {
            $res['savedCalculationPrice'] = $this->savedCalculationPrice;
        }

        if (null !== $this->savedCalculationPriceUnit) {
            $res['savedCalculationPriceUnit'] = $this->savedCalculationPriceUnit;
        }

        if (null !== $this->savedCalculationUnit) {
            $res['savedCalculationUnit'] = $this->savedCalculationUnit;
        }

        if (null !== $this->savedCu) {
            $res['savedCu'] = $this->savedCu;
        }

        if (null !== $this->savedTime) {
            $res['savedTime'] = $this->savedTime;
        }

        if (null !== $this->usedStorage) {
            $res['usedStorage'] = $this->usedStorage;
        }

        if (null !== $this->usedStorageUnit) {
            $res['usedStorageUnit'] = $this->usedStorageUnit;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['count'])) {
            $model->count = $map['count'];
        }

        if (isset($map['date'])) {
            $model->date = $map['date'];
        }

        if (isset($map['savedCalculation'])) {
            $model->savedCalculation = $map['savedCalculation'];
        }

        if (isset($map['savedCalculationPrice'])) {
            $model->savedCalculationPrice = $map['savedCalculationPrice'];
        }

        if (isset($map['savedCalculationPriceUnit'])) {
            $model->savedCalculationPriceUnit = $map['savedCalculationPriceUnit'];
        }

        if (isset($map['savedCalculationUnit'])) {
            $model->savedCalculationUnit = $map['savedCalculationUnit'];
        }

        if (isset($map['savedCu'])) {
            $model->savedCu = $map['savedCu'];
        }

        if (isset($map['savedTime'])) {
            $model->savedTime = $map['savedTime'];
        }

        if (isset($map['usedStorage'])) {
            $model->usedStorage = $map['usedStorage'];
        }

        if (isset($map['usedStorageUnit'])) {
            $model->usedStorageUnit = $map['usedStorageUnit'];
        }

        return $model;
    }
}
