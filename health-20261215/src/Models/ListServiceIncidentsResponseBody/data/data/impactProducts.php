<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Health\V20261215\Models\ListServiceIncidentsResponseBody\data\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Health\V20261215\Models\ListServiceIncidentsResponseBody\data\data\impactProducts\productName;

class impactProducts extends Model
{
    /**
     * @var string
     */
    public $productCode;

    /**
     * @var productName
     */
    public $productName;
    protected $_name = [
        'productCode' => 'ProductCode',
        'productName' => 'ProductName',
    ];

    public function validate()
    {
        if (null !== $this->productName) {
            $this->productName->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->productCode) {
            $res['ProductCode'] = $this->productCode;
        }

        if (null !== $this->productName) {
            $res['ProductName'] = null !== $this->productName ? $this->productName->toArray($noStream) : $this->productName;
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
        if (isset($map['ProductCode'])) {
            $model->productCode = $map['ProductCode'];
        }

        if (isset($map['ProductName'])) {
            $model->productName = productName::fromMap($map['ProductName']);
        }

        return $model;
    }
}
