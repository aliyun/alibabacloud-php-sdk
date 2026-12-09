<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EhpcInstant\V20230701\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\EhpcInstant\V20230701\Models\UpdateFirewallPolicyRequest\firewallRules;

class UpdateFirewallPolicyRequest extends Model
{
    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $firewallPolicyId;

    /**
     * @var firewallRules[]
     */
    public $firewallRules;

    /**
     * @var string
     */
    public $name;
    protected $_name = [
        'description' => 'Description',
        'firewallPolicyId' => 'FirewallPolicyId',
        'firewallRules' => 'FirewallRules',
        'name' => 'Name',
    ];

    public function validate()
    {
        if (\is_array($this->firewallRules)) {
            Model::validateArray($this->firewallRules);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->firewallPolicyId) {
            $res['FirewallPolicyId'] = $this->firewallPolicyId;
        }

        if (null !== $this->firewallRules) {
            if (\is_array($this->firewallRules)) {
                $res['FirewallRules'] = [];
                $n1 = 0;
                foreach ($this->firewallRules as $item1) {
                    $res['FirewallRules'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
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
        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['FirewallPolicyId'])) {
            $model->firewallPolicyId = $map['FirewallPolicyId'];
        }

        if (isset($map['FirewallRules'])) {
            if (!empty($map['FirewallRules'])) {
                $model->firewallRules = [];
                $n1 = 0;
                foreach ($map['FirewallRules'] as $item1) {
                    $model->firewallRules[$n1] = firewallRules::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        return $model;
    }
}
