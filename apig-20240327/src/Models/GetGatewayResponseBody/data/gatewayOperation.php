<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayResponseBody\data;

use AlibabaCloud\Dara\Model;

class gatewayOperation extends Model
{
    /**
     * @var bool
     */
    public $enterpriseUpgrading;
    protected $_name = [
        'enterpriseUpgrading' => 'enterpriseUpgrading',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->enterpriseUpgrading) {
            $res['enterpriseUpgrading'] = $this->enterpriseUpgrading;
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
        if (isset($map['enterpriseUpgrading'])) {
            $model->enterpriseUpgrading = $map['enterpriseUpgrading'];
        }

        return $model;
    }
}
