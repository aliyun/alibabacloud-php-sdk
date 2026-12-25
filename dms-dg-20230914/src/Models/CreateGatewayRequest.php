<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsdg\V20230914\Models;

use AlibabaCloud\Dara\Model;

class CreateGatewayRequest extends Model
{
    /**
     * @var string
     */
    public $gatewayDesc;

    /**
     * @var string
     */
    public $gatewayName;

    /**
     * @var string
     */
    public $regionId;
    protected $_name = [
        'gatewayDesc' => 'GatewayDesc',
        'gatewayName' => 'GatewayName',
        'regionId' => 'RegionId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->gatewayDesc) {
            $res['GatewayDesc'] = $this->gatewayDesc;
        }

        if (null !== $this->gatewayName) {
            $res['GatewayName'] = $this->gatewayName;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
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
        if (isset($map['GatewayDesc'])) {
            $model->gatewayDesc = $map['GatewayDesc'];
        }

        if (isset($map['GatewayName'])) {
            $model->gatewayName = $map['GatewayName'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        return $model;
    }
}
