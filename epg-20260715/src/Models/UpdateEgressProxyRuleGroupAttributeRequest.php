<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EPG\V20260715\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\EPG\V20260715\Models\UpdateEgressProxyRuleGroupAttributeRequest\forwardPolicy;

class UpdateEgressProxyRuleGroupAttributeRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $description;

    /**
     * @var bool
     */
    public $dryRun;

    /**
     * @var string
     */
    public $egressProxyIpPoolId;

    /**
     * @var string
     */
    public $egressProxyRuleGroupId;

    /**
     * @var string
     */
    public $egressProxyRuleGroupName;

    /**
     * @var forwardPolicy
     */
    public $forwardPolicy;
    protected $_name = [
        'clientToken' => 'ClientToken',
        'description' => 'Description',
        'dryRun' => 'DryRun',
        'egressProxyIpPoolId' => 'EgressProxyIpPoolId',
        'egressProxyRuleGroupId' => 'EgressProxyRuleGroupId',
        'egressProxyRuleGroupName' => 'EgressProxyRuleGroupName',
        'forwardPolicy' => 'ForwardPolicy',
    ];

    public function validate()
    {
        if (null !== $this->forwardPolicy) {
            $this->forwardPolicy->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->dryRun) {
            $res['DryRun'] = $this->dryRun;
        }

        if (null !== $this->egressProxyIpPoolId) {
            $res['EgressProxyIpPoolId'] = $this->egressProxyIpPoolId;
        }

        if (null !== $this->egressProxyRuleGroupId) {
            $res['EgressProxyRuleGroupId'] = $this->egressProxyRuleGroupId;
        }

        if (null !== $this->egressProxyRuleGroupName) {
            $res['EgressProxyRuleGroupName'] = $this->egressProxyRuleGroupName;
        }

        if (null !== $this->forwardPolicy) {
            $res['ForwardPolicy'] = null !== $this->forwardPolicy ? $this->forwardPolicy->toArray($noStream) : $this->forwardPolicy;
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
        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['DryRun'])) {
            $model->dryRun = $map['DryRun'];
        }

        if (isset($map['EgressProxyIpPoolId'])) {
            $model->egressProxyIpPoolId = $map['EgressProxyIpPoolId'];
        }

        if (isset($map['EgressProxyRuleGroupId'])) {
            $model->egressProxyRuleGroupId = $map['EgressProxyRuleGroupId'];
        }

        if (isset($map['EgressProxyRuleGroupName'])) {
            $model->egressProxyRuleGroupName = $map['EgressProxyRuleGroupName'];
        }

        if (isset($map['ForwardPolicy'])) {
            $model->forwardPolicy = forwardPolicy::fromMap($map['ForwardPolicy']);
        }

        return $model;
    }
}
