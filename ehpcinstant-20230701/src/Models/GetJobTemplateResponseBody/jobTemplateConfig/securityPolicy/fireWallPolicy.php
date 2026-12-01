<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EhpcInstant\V20230701\Models\GetJobTemplateResponseBody\jobTemplateConfig\securityPolicy;

use AlibabaCloud\Dara\Model;

class fireWallPolicy extends Model
{
    /**
     * @var string[]
     */
    public $firewallPolicyIds;
    protected $_name = [
        'firewallPolicyIds' => 'FirewallPolicyIds',
    ];

    public function validate()
    {
        if (\is_array($this->firewallPolicyIds)) {
            Model::validateArray($this->firewallPolicyIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->firewallPolicyIds) {
            if (\is_array($this->firewallPolicyIds)) {
                $res['FirewallPolicyIds'] = [];
                $n1 = 0;
                foreach ($this->firewallPolicyIds as $item1) {
                    $res['FirewallPolicyIds'][$n1] = $item1;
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
        if (isset($map['FirewallPolicyIds'])) {
            if (!empty($map['FirewallPolicyIds'])) {
                $model->firewallPolicyIds = [];
                $n1 = 0;
                foreach ($map['FirewallPolicyIds'] as $item1) {
                    $model->firewallPolicyIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
