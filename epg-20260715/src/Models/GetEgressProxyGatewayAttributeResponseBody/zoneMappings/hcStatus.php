<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EPG\V20260715\Models\GetEgressProxyGatewayAttributeResponseBody\zoneMappings;

use AlibabaCloud\Dara\Model;

class hcStatus extends Model
{
    /**
     * @var string
     */
    public $privateIpv4HcStatus;
    protected $_name = [
        'privateIpv4HcStatus' => 'PrivateIpv4HcStatus',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->privateIpv4HcStatus) {
            $res['PrivateIpv4HcStatus'] = $this->privateIpv4HcStatus;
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
        if (isset($map['PrivateIpv4HcStatus'])) {
            $model->privateIpv4HcStatus = $map['PrivateIpv4HcStatus'];
        }

        return $model;
    }
}
