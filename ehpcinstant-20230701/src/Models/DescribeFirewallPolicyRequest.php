<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EhpcInstant\V20230701\Models;

use AlibabaCloud\Dara\Model;

class DescribeFirewallPolicyRequest extends Model
{
    /**
     * @var string
     */
    public $firewallPolicyId;
    protected $_name = [
        'firewallPolicyId' => 'FirewallPolicyId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->firewallPolicyId) {
            $res['FirewallPolicyId'] = $this->firewallPolicyId;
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
        if (isset($map['FirewallPolicyId'])) {
            $model->firewallPolicyId = $map['FirewallPolicyId'];
        }

        return $model;
    }
}
