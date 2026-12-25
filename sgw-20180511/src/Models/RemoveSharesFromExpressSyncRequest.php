<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models;

use AlibabaCloud\Dara\Model;

class RemoveSharesFromExpressSyncRequest extends Model
{
    /**
     * @var string
     */
    public $expressSyncId;

    /**
     * @var string
     */
    public $gatewayShares;

    /**
     * @var string
     */
    public $securityToken;
    protected $_name = [
        'expressSyncId' => 'ExpressSyncId',
        'gatewayShares' => 'GatewayShares',
        'securityToken' => 'SecurityToken',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->expressSyncId) {
            $res['ExpressSyncId'] = $this->expressSyncId;
        }

        if (null !== $this->gatewayShares) {
            $res['GatewayShares'] = $this->gatewayShares;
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
        if (isset($map['ExpressSyncId'])) {
            $model->expressSyncId = $map['ExpressSyncId'];
        }

        if (isset($map['GatewayShares'])) {
            $model->gatewayShares = $map['GatewayShares'];
        }

        if (isset($map['SecurityToken'])) {
            $model->securityToken = $map['SecurityToken'];
        }

        return $model;
    }
}
