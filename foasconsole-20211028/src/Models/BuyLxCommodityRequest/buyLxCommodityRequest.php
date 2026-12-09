<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Foasconsole\V20211028\Models\BuyLxCommodityRequest;

use AlibabaCloud\Dara\Model;

class buyLxCommodityRequest extends Model
{
    /**
     * @var string
     */
    public $commodityName;

    /**
     * @var int
     */
    public $commodityNum;

    /**
     * @var string
     */
    public $commoditySpec;

    /**
     * @var string
     */
    public $commodityType;

    /**
     * @var int
     */
    public $duration;

    /**
     * @var string
     */
    public $pricingCycle;
    protected $_name = [
        'commodityName' => 'CommodityName',
        'commodityNum' => 'CommodityNum',
        'commoditySpec' => 'CommoditySpec',
        'commodityType' => 'CommodityType',
        'duration' => 'Duration',
        'pricingCycle' => 'PricingCycle',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->commodityName) {
            $res['CommodityName'] = $this->commodityName;
        }

        if (null !== $this->commodityNum) {
            $res['CommodityNum'] = $this->commodityNum;
        }

        if (null !== $this->commoditySpec) {
            $res['CommoditySpec'] = $this->commoditySpec;
        }

        if (null !== $this->commodityType) {
            $res['CommodityType'] = $this->commodityType;
        }

        if (null !== $this->duration) {
            $res['Duration'] = $this->duration;
        }

        if (null !== $this->pricingCycle) {
            $res['PricingCycle'] = $this->pricingCycle;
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
        if (isset($map['CommodityName'])) {
            $model->commodityName = $map['CommodityName'];
        }

        if (isset($map['CommodityNum'])) {
            $model->commodityNum = $map['CommodityNum'];
        }

        if (isset($map['CommoditySpec'])) {
            $model->commoditySpec = $map['CommoditySpec'];
        }

        if (isset($map['CommodityType'])) {
            $model->commodityType = $map['CommodityType'];
        }

        if (isset($map['Duration'])) {
            $model->duration = $map['Duration'];
        }

        if (isset($map['PricingCycle'])) {
            $model->pricingCycle = $map['PricingCycle'];
        }

        return $model;
    }
}
