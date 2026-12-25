<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models;

use AlibabaCloud\Dara\Model;

class DeleteGatewayRequest extends Model
{
    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var string
     */
    public $reasonDetail;

    /**
     * @var string
     */
    public $reasonType;

    /**
     * @var string
     */
    public $securityToken;
    protected $_name = [
        'gatewayId' => 'GatewayId',
        'reasonDetail' => 'ReasonDetail',
        'reasonType' => 'ReasonType',
        'securityToken' => 'SecurityToken',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->gatewayId) {
            $res['GatewayId'] = $this->gatewayId;
        }

        if (null !== $this->reasonDetail) {
            $res['ReasonDetail'] = $this->reasonDetail;
        }

        if (null !== $this->reasonType) {
            $res['ReasonType'] = $this->reasonType;
        }

        if (null !== $this->securityToken) {
            $res['SecurityToken'] = $this->securityToken;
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
        if (isset($map['GatewayId'])) {
            $model->gatewayId = $map['GatewayId'];
        }

        if (isset($map['ReasonDetail'])) {
            $model->reasonDetail = $map['ReasonDetail'];
        }

        if (isset($map['ReasonType'])) {
            $model->reasonType = $map['ReasonType'];
        }

        if (isset($map['SecurityToken'])) {
            $model->securityToken = $map['SecurityToken'];
        }

        return $model;
    }
}
