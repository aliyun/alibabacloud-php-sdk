<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetMvRecommendationsUtilityByProjectResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var float
     */
    public $calculationRate;

    /**
     * @var float
     */
    public $costCuRate;

    /**
     * @var float
     */
    public $cseTotalCalculation;

    /**
     * @var string
     */
    public $cseTotalCalculationUnit;

    /**
     * @var string
     */
    public $ds;

    /**
     * @var float
     */
    public $effectedCalculation;

    /**
     * @var string
     */
    public $effectedCalculationUnit;

    /**
     * @var float
     */
    public $effectedCostCu;

    /**
     * @var int
     */
    public $effectedInstanceCount;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var float
     */
    public $totalCalculation;

    /**
     * @var string
     */
    public $totalCalculationUnit;

    /**
     * @var float
     */
    public $totalCostCu;

    /**
     * @var int
     */
    public $totalInstanceCount;
    protected $_name = [
        'calculationRate' => 'calculationRate',
        'costCuRate' => 'costCuRate',
        'cseTotalCalculation' => 'cseTotalCalculation',
        'cseTotalCalculationUnit' => 'cseTotalCalculationUnit',
        'ds' => 'ds',
        'effectedCalculation' => 'effectedCalculation',
        'effectedCalculationUnit' => 'effectedCalculationUnit',
        'effectedCostCu' => 'effectedCostCu',
        'effectedInstanceCount' => 'effectedInstanceCount',
        'projectName' => 'projectName',
        'totalCalculation' => 'totalCalculation',
        'totalCalculationUnit' => 'totalCalculationUnit',
        'totalCostCu' => 'totalCostCu',
        'totalInstanceCount' => 'totalInstanceCount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->calculationRate) {
            $res['calculationRate'] = $this->calculationRate;
        }

        if (null !== $this->costCuRate) {
            $res['costCuRate'] = $this->costCuRate;
        }

        if (null !== $this->cseTotalCalculation) {
            $res['cseTotalCalculation'] = $this->cseTotalCalculation;
        }

        if (null !== $this->cseTotalCalculationUnit) {
            $res['cseTotalCalculationUnit'] = $this->cseTotalCalculationUnit;
        }

        if (null !== $this->ds) {
            $res['ds'] = $this->ds;
        }

        if (null !== $this->effectedCalculation) {
            $res['effectedCalculation'] = $this->effectedCalculation;
        }

        if (null !== $this->effectedCalculationUnit) {
            $res['effectedCalculationUnit'] = $this->effectedCalculationUnit;
        }

        if (null !== $this->effectedCostCu) {
            $res['effectedCostCu'] = $this->effectedCostCu;
        }

        if (null !== $this->effectedInstanceCount) {
            $res['effectedInstanceCount'] = $this->effectedInstanceCount;
        }

        if (null !== $this->projectName) {
            $res['projectName'] = $this->projectName;
        }

        if (null !== $this->totalCalculation) {
            $res['totalCalculation'] = $this->totalCalculation;
        }

        if (null !== $this->totalCalculationUnit) {
            $res['totalCalculationUnit'] = $this->totalCalculationUnit;
        }

        if (null !== $this->totalCostCu) {
            $res['totalCostCu'] = $this->totalCostCu;
        }

        if (null !== $this->totalInstanceCount) {
            $res['totalInstanceCount'] = $this->totalInstanceCount;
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
        if (isset($map['calculationRate'])) {
            $model->calculationRate = $map['calculationRate'];
        }

        if (isset($map['costCuRate'])) {
            $model->costCuRate = $map['costCuRate'];
        }

        if (isset($map['cseTotalCalculation'])) {
            $model->cseTotalCalculation = $map['cseTotalCalculation'];
        }

        if (isset($map['cseTotalCalculationUnit'])) {
            $model->cseTotalCalculationUnit = $map['cseTotalCalculationUnit'];
        }

        if (isset($map['ds'])) {
            $model->ds = $map['ds'];
        }

        if (isset($map['effectedCalculation'])) {
            $model->effectedCalculation = $map['effectedCalculation'];
        }

        if (isset($map['effectedCalculationUnit'])) {
            $model->effectedCalculationUnit = $map['effectedCalculationUnit'];
        }

        if (isset($map['effectedCostCu'])) {
            $model->effectedCostCu = $map['effectedCostCu'];
        }

        if (isset($map['effectedInstanceCount'])) {
            $model->effectedInstanceCount = $map['effectedInstanceCount'];
        }

        if (isset($map['projectName'])) {
            $model->projectName = $map['projectName'];
        }

        if (isset($map['totalCalculation'])) {
            $model->totalCalculation = $map['totalCalculation'];
        }

        if (isset($map['totalCalculationUnit'])) {
            $model->totalCalculationUnit = $map['totalCalculationUnit'];
        }

        if (isset($map['totalCostCu'])) {
            $model->totalCostCu = $map['totalCostCu'];
        }

        if (isset($map['totalInstanceCount'])) {
            $model->totalInstanceCount = $map['totalInstanceCount'];
        }

        return $model;
    }
}
