<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudfw\V20171207\Models\ListTlsInspectRulesResponseBody\tlsInspectRules;

use AlibabaCloud\Dara\Model;

class associationFirewalls extends Model
{
    /**
     * @var string
     */
    public $assetId;

    /**
     * @var string
     */
    public $firewallType;
    protected $_name = [
        'assetId' => 'AssetId',
        'firewallType' => 'FirewallType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assetId) {
            $res['AssetId'] = $this->assetId;
        }

        if (null !== $this->firewallType) {
            $res['FirewallType'] = $this->firewallType;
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
        if (isset($map['AssetId'])) {
            $model->assetId = $map['AssetId'];
        }

        if (isset($map['FirewallType'])) {
            $model->firewallType = $map['FirewallType'];
        }

        return $model;
    }
}
