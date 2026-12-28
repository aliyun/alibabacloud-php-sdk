<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\DescribeProductMetaResponseBody\productCodes;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\DescribeProductMetaResponseBody\productCodes\eventMeta\products;

class eventMeta extends Model
{
    /**
     * @var products[]
     */
    public $products;
    protected $_name = [
        'products' => 'products',
    ];

    public function validate()
    {
        if (\is_array($this->products)) {
            Model::validateArray($this->products);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->products) {
            if (\is_array($this->products)) {
                $res['products'] = [];
                $n1 = 0;
                foreach ($this->products as $item1) {
                    $res['products'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['products'])) {
            if (!empty($map['products'])) {
                $model->products = [];
                $n1 = 0;
                foreach ($map['products'] as $item1) {
                    $model->products[$n1] = products::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
