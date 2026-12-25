<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models;

use AlibabaCloud\Dara\Model;

class ExpandGatewayNetworkBandwidthRequest extends Model
{
    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var int
     */
    public $newNetworkBandwidth;

    /**
     * @var string
     */
    public $securityToken;
    protected $_name = [
        'gatewayId' => 'GatewayId',
        'newNetworkBandwidth' => 'NewNetworkBandwidth',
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

        if (null !== $this->newNetworkBandwidth) {
            $res['NewNetworkBandwidth'] = $this->newNetworkBandwidth;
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

        if (isset($map['NewNetworkBandwidth'])) {
            $model->newNetworkBandwidth = $map['NewNetworkBandwidth'];
        }

        if (isset($map['SecurityToken'])) {
            $model->securityToken = $map['SecurityToken'];
        }

        return $model;
    }
}
