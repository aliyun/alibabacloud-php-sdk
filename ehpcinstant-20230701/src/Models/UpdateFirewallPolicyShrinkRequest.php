<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EhpcInstant\V20230701\Models;

use AlibabaCloud\Dara\Model;

class UpdateFirewallPolicyShrinkRequest extends Model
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
     * @var string
     */
    public $firewallRulesShrink;

    /**
     * @var string
     */
    public $name;
    protected $_name = [
        'description' => 'Description',
        'firewallPolicyId' => 'FirewallPolicyId',
        'firewallRulesShrink' => 'FirewallRules',
        'name' => 'Name',
    ];

    public function validate()
    {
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

        if (null !== $this->firewallRulesShrink) {
            $res['FirewallRules'] = $this->firewallRulesShrink;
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
            $model->firewallRulesShrink = $map['FirewallRules'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        return $model;
    }
}
