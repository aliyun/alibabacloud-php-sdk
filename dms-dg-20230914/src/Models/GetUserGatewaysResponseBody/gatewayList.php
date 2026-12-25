<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsdg\V20230914\Models\GetUserGatewaysResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\GetUserGatewaysResponseBody\gatewayList\gateway;

class gatewayList extends Model
{
    /**
     * @var gateway[]
     */
    public $gateway;
    protected $_name = [
        'gateway' => 'Gateway',
    ];

    public function validate()
    {
        if (\is_array($this->gateway)) {
            Model::validateArray($this->gateway);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->gateway) {
            if (\is_array($this->gateway)) {
                $res['Gateway'] = [];
                $n1 = 0;
                foreach ($this->gateway as $item1) {
                    $res['Gateway'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['Gateway'])) {
            if (!empty($map['Gateway'])) {
                $model->gateway = [];
                $n1 = 0;
                foreach ($map['Gateway'] as $item1) {
                    $model->gateway[$n1] = gateway::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
