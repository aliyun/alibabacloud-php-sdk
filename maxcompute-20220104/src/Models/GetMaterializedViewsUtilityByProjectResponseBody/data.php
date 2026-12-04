<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMaterializedViewsUtilityByProjectResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $ds;

    /**
     * @var string
     */
    public $projectName;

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
    public $savedPrice;

    /**
     * @var string
     */
    public $savedPriceUnit;

    /**
     * @var float
     */
    public $savedTime;

    /**
     * @var string
     */
    public $savedTimeUnit;

    /**
     * @var int
     */
    public $usageNum;
    protected $_name = [
        'ds' => 'ds',
        'projectName' => 'projectName',
        'savedCalculation' => 'savedCalculation',
        'savedCalculationPrice' => 'savedCalculationPrice',
        'savedCalculationPriceUnit' => 'savedCalculationPriceUnit',
        'savedCalculationUnit' => 'savedCalculationUnit',
        'savedCu' => 'savedCu',
        'savedPrice' => 'savedPrice',
        'savedPriceUnit' => 'savedPriceUnit',
        'savedTime' => 'savedTime',
        'savedTimeUnit' => 'savedTimeUnit',
        'usageNum' => 'usageNum',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->ds) {
            $res['ds'] = $this->ds;
        }

        if (null !== $this->projectName) {
            $res['projectName'] = $this->projectName;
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

        if (null !== $this->savedPrice) {
            $res['savedPrice'] = $this->savedPrice;
        }

        if (null !== $this->savedPriceUnit) {
            $res['savedPriceUnit'] = $this->savedPriceUnit;
        }

        if (null !== $this->savedTime) {
            $res['savedTime'] = $this->savedTime;
        }

        if (null !== $this->savedTimeUnit) {
            $res['savedTimeUnit'] = $this->savedTimeUnit;
        }

        if (null !== $this->usageNum) {
            $res['usageNum'] = $this->usageNum;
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
        if (isset($map['ds'])) {
            $model->ds = $map['ds'];
        }

        if (isset($map['projectName'])) {
            $model->projectName = $map['projectName'];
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

        if (isset($map['savedPrice'])) {
            $model->savedPrice = $map['savedPrice'];
        }

        if (isset($map['savedPriceUnit'])) {
            $model->savedPriceUnit = $map['savedPriceUnit'];
        }

        if (isset($map['savedTime'])) {
            $model->savedTime = $map['savedTime'];
        }

        if (isset($map['savedTimeUnit'])) {
            $model->savedTimeUnit = $map['savedTimeUnit'];
        }

        if (isset($map['usageNum'])) {
            $model->usageNum = $map['usageNum'];
        }

        return $model;
    }
}
