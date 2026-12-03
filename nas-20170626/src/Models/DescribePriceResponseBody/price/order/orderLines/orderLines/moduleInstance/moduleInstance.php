<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models\DescribePriceResponseBody\price\order\orderLines\orderLines\moduleInstance;

use AlibabaCloud\Dara\Model;

class moduleInstance extends Model
{
    /**
     * @var float
     */
    public $discountFee;

    /**
     * @var string
     */
    public $finalUnitFee;

    /**
     * @var string
     */
    public $moduleCode;

    /**
     * @var string
     */
    public $moduleName;

    /**
     * @var string
     */
    public $originUnitFee;

    /**
     * @var float
     */
    public $payFee;

    /**
     * @var string
     */
    public $priceUnit;

    /**
     * @var float
     */
    public $totalProductFee;
    protected $_name = [
        'discountFee' => 'DiscountFee',
        'finalUnitFee' => 'FinalUnitFee',
        'moduleCode' => 'ModuleCode',
        'moduleName' => 'ModuleName',
        'originUnitFee' => 'OriginUnitFee',
        'payFee' => 'PayFee',
        'priceUnit' => 'PriceUnit',
        'totalProductFee' => 'TotalProductFee',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->discountFee) {
            $res['DiscountFee'] = $this->discountFee;
        }

        if (null !== $this->finalUnitFee) {
            $res['FinalUnitFee'] = $this->finalUnitFee;
        }

        if (null !== $this->moduleCode) {
            $res['ModuleCode'] = $this->moduleCode;
        }

        if (null !== $this->moduleName) {
            $res['ModuleName'] = $this->moduleName;
        }

        if (null !== $this->originUnitFee) {
            $res['OriginUnitFee'] = $this->originUnitFee;
        }

        if (null !== $this->payFee) {
            $res['PayFee'] = $this->payFee;
        }

        if (null !== $this->priceUnit) {
            $res['PriceUnit'] = $this->priceUnit;
        }

        if (null !== $this->totalProductFee) {
            $res['TotalProductFee'] = $this->totalProductFee;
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
        if (isset($map['DiscountFee'])) {
            $model->discountFee = $map['DiscountFee'];
        }

        if (isset($map['FinalUnitFee'])) {
            $model->finalUnitFee = $map['FinalUnitFee'];
        }

        if (isset($map['ModuleCode'])) {
            $model->moduleCode = $map['ModuleCode'];
        }

        if (isset($map['ModuleName'])) {
            $model->moduleName = $map['ModuleName'];
        }

        if (isset($map['OriginUnitFee'])) {
            $model->originUnitFee = $map['OriginUnitFee'];
        }

        if (isset($map['PayFee'])) {
            $model->payFee = $map['PayFee'];
        }

        if (isset($map['PriceUnit'])) {
            $model->priceUnit = $map['PriceUnit'];
        }

        if (isset($map['TotalProductFee'])) {
            $model->totalProductFee = $map['TotalProductFee'];
        }

        return $model;
    }
}
