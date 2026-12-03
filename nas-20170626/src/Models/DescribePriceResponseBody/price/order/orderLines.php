<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models\DescribePriceResponseBody\price\order;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\NAS\V20170626\Models\DescribePriceResponseBody\price\order\orderLines\orderLines;

class orderLines extends Model
{
    /**
     * @var orderLines[]
     */
    public $orderLines;
    protected $_name = [
        'orderLines' => 'OrderLines',
    ];

    public function validate()
    {
        if (\is_array($this->orderLines)) {
            Model::validateArray($this->orderLines);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->orderLines) {
            if (\is_array($this->orderLines)) {
                $res['OrderLines'] = [];
                $n1 = 0;
                foreach ($this->orderLines as $item1) {
                    $res['OrderLines'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['OrderLines'])) {
            if (!empty($map['OrderLines'])) {
                $model->orderLines = [];
                $n1 = 0;
                foreach ($map['OrderLines'] as $item1) {
                    $model->orderLines[$n1] = self::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
