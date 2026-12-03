<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models\DescribePriceResponseBody\price;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\NAS\V20170626\Models\DescribePriceResponseBody\price\order\orderLines;

class order extends Model
{
    /**
     * @var string
     */
    public $currency;

    /**
     * @var orderLines
     */
    public $orderLines;
    protected $_name = [
        'currency' => 'Currency',
        'orderLines' => 'OrderLines',
    ];

    public function validate()
    {
        if (null !== $this->orderLines) {
            $this->orderLines->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->currency) {
            $res['Currency'] = $this->currency;
        }

        if (null !== $this->orderLines) {
            $res['OrderLines'] = null !== $this->orderLines ? $this->orderLines->toArray($noStream) : $this->orderLines;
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

        if (isset($map['OrderLines'])) {
            $model->orderLines = orderLines::fromMap($map['OrderLines']);
        }

        return $model;
    }
}
