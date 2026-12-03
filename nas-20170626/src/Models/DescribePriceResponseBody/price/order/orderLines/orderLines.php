<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models\DescribePriceResponseBody\price\order\orderLines;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\NAS\V20170626\Models\DescribePriceResponseBody\price\order\orderLines\orderLines\moduleInstance;

class orderLines extends Model
{
    /**
     * @var string
     */
    public $chargeType;

    /**
     * @var string
     */
    public $commodityCode;

    /**
     * @var string
     */
    public $commodityName;

    /**
     * @var float
     */
    public $discountPrice;

    /**
     * @var moduleInstance
     */
    public $moduleInstance;

    /**
     * @var float
     */
    public $totalCostPrice;

    /**
     * @var float
     */
    public $totalPrice;
    protected $_name = [
        'chargeType' => 'ChargeType',
        'commodityCode' => 'CommodityCode',
        'commodityName' => 'CommodityName',
        'discountPrice' => 'DiscountPrice',
        'moduleInstance' => 'ModuleInstance',
        'totalCostPrice' => 'TotalCostPrice',
        'totalPrice' => 'TotalPrice',
    ];

    public function validate()
    {
        if (null !== $this->moduleInstance) {
            $this->moduleInstance->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->chargeType) {
            $res['ChargeType'] = $this->chargeType;
        }

        if (null !== $this->commodityCode) {
            $res['CommodityCode'] = $this->commodityCode;
        }

        if (null !== $this->commodityName) {
            $res['CommodityName'] = $this->commodityName;
        }

        if (null !== $this->discountPrice) {
            $res['DiscountPrice'] = $this->discountPrice;
        }

        if (null !== $this->moduleInstance) {
            $res['ModuleInstance'] = null !== $this->moduleInstance ? $this->moduleInstance->toArray($noStream) : $this->moduleInstance;
        }

        if (null !== $this->totalCostPrice) {
            $res['TotalCostPrice'] = $this->totalCostPrice;
        }

        if (null !== $this->totalPrice) {
            $res['TotalPrice'] = $this->totalPrice;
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
        if (isset($map['ChargeType'])) {
            $model->chargeType = $map['ChargeType'];
        }

        if (isset($map['CommodityCode'])) {
            $model->commodityCode = $map['CommodityCode'];
        }

        if (isset($map['CommodityName'])) {
            $model->commodityName = $map['CommodityName'];
        }

        if (isset($map['DiscountPrice'])) {
            $model->discountPrice = $map['DiscountPrice'];
        }

        if (isset($map['ModuleInstance'])) {
            $model->moduleInstance = moduleInstance::fromMap($map['ModuleInstance']);
        }

        if (isset($map['TotalCostPrice'])) {
            $model->totalCostPrice = $map['TotalCostPrice'];
        }

        if (isset($map['TotalPrice'])) {
            $model->totalPrice = $map['TotalPrice'];
        }

        return $model;
    }
}
