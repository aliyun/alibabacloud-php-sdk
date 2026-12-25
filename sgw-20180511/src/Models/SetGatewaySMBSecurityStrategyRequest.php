<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models;

use AlibabaCloud\Dara\Model;

class SetGatewaySMBSecurityStrategyRequest extends Model
{
    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var string
     */
    public $securityStrategy;

    /**
     * @var string
     */
    public $securityToken;

    /**
     * @var string
     */
    public $smbEncryptStrategy;
    protected $_name = [
        'gatewayId' => 'GatewayId',
        'securityStrategy' => 'SecurityStrategy',
        'securityToken' => 'SecurityToken',
        'smbEncryptStrategy' => 'SmbEncryptStrategy',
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

        if (null !== $this->securityStrategy) {
            $res['SecurityStrategy'] = $this->securityStrategy;
        }

        if (null !== $this->securityToken) {
            $res['SecurityToken'] = $this->securityToken;
        }

        if (null !== $this->smbEncryptStrategy) {
            $res['SmbEncryptStrategy'] = $this->smbEncryptStrategy;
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

        if (isset($map['SecurityStrategy'])) {
            $model->securityStrategy = $map['SecurityStrategy'];
        }

        if (isset($map['SecurityToken'])) {
            $model->securityToken = $map['SecurityToken'];
        }

        if (isset($map['SmbEncryptStrategy'])) {
            $model->smbEncryptStrategy = $map['SmbEncryptStrategy'];
        }

        return $model;
    }
}
