<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardb\V20170801\Models\ResizeAIDBClusterModelResponseBody;

use AlibabaCloud\Dara\Model;

class pricingPreview extends Model
{
    /**
     * @var string
     */
    public $currency;

    /**
     * @var string
     */
    public $currentPrice;

    /**
     * @var string
     */
    public $plannedPrice;

    /**
     * @var string
     */
    public $pricingCycle;
    protected $_name = [
        'currency' => 'Currency',
        'currentPrice' => 'CurrentPrice',
        'plannedPrice' => 'PlannedPrice',
        'pricingCycle' => 'PricingCycle',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->currency) {
            $res['Currency'] = $this->currency;
        }

        if (null !== $this->currentPrice) {
            $res['CurrentPrice'] = $this->currentPrice;
        }

        if (null !== $this->plannedPrice) {
            $res['PlannedPrice'] = $this->plannedPrice;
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
        if (isset($map['Currency'])) {
            $model->currency = $map['Currency'];
        }

        if (isset($map['CurrentPrice'])) {
            $model->currentPrice = $map['CurrentPrice'];
        }

        if (isset($map['PlannedPrice'])) {
            $model->plannedPrice = $map['PlannedPrice'];
        }

        if (isset($map['PricingCycle'])) {
            $model->pricingCycle = $map['PricingCycle'];
        }

        return $model;
    }
}
