<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayModificationClassesResponseBody\targetGatewayClasses;

use AlibabaCloud\Dara\Model;

class targetGatewayClass extends Model
{
    /**
     * @var string
     */
    public $gatewayClass;

    /**
     * @var bool
     */
    public $isAvailable;
    protected $_name = [
        'gatewayClass' => 'GatewayClass',
        'isAvailable' => 'IsAvailable',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->gatewayClass) {
            $res['GatewayClass'] = $this->gatewayClass;
        }

        if (null !== $this->isAvailable) {
            $res['IsAvailable'] = $this->isAvailable;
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
        if (isset($map['GatewayClass'])) {
            $model->gatewayClass = $map['GatewayClass'];
        }

        if (isset($map['IsAvailable'])) {
            $model->isAvailable = $map['IsAvailable'];
        }

        return $model;
    }
}
