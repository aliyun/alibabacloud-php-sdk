<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\CreateWorkspaceRequest\probeTargets;

class CreateWorkspaceRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string[]
     */
    public $customerVSwitchIds;

    /**
     * @var string
     */
    public $customerVpcId;

    /**
     * @var string
     */
    public $customerVpcRegion;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $name;

    /**
     * @var probeTargets[]
     */
    public $probeTargets;

    /**
     * @var string[]
     */
    public $securityGroupHintIds;

    /**
     * @var string
     */
    public $testSubnetMode;
    protected $_name = [
        'clientToken' => 'ClientToken',
        'customerVSwitchIds' => 'CustomerVSwitchIds',
        'customerVpcId' => 'CustomerVpcId',
        'customerVpcRegion' => 'CustomerVpcRegion',
        'description' => 'Description',
        'name' => 'Name',
        'probeTargets' => 'ProbeTargets',
        'securityGroupHintIds' => 'SecurityGroupHintIds',
        'testSubnetMode' => 'TestSubnetMode',
    ];

    public function validate()
    {
        if (\is_array($this->customerVSwitchIds)) {
            Model::validateArray($this->customerVSwitchIds);
        }
        if (\is_array($this->probeTargets)) {
            Model::validateArray($this->probeTargets);
        }
        if (\is_array($this->securityGroupHintIds)) {
            Model::validateArray($this->securityGroupHintIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->customerVSwitchIds) {
            if (\is_array($this->customerVSwitchIds)) {
                $res['CustomerVSwitchIds'] = [];
                $n1 = 0;
                foreach ($this->customerVSwitchIds as $item1) {
                    $res['CustomerVSwitchIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->customerVpcId) {
            $res['CustomerVpcId'] = $this->customerVpcId;
        }

        if (null !== $this->customerVpcRegion) {
            $res['CustomerVpcRegion'] = $this->customerVpcRegion;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->probeTargets) {
            if (\is_array($this->probeTargets)) {
                $res['ProbeTargets'] = [];
                $n1 = 0;
                foreach ($this->probeTargets as $item1) {
                    $res['ProbeTargets'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->securityGroupHintIds) {
            if (\is_array($this->securityGroupHintIds)) {
                $res['SecurityGroupHintIds'] = [];
                $n1 = 0;
                foreach ($this->securityGroupHintIds as $item1) {
                    $res['SecurityGroupHintIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->testSubnetMode) {
            $res['TestSubnetMode'] = $this->testSubnetMode;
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

        if (isset($map['CustomerVSwitchIds'])) {
            if (!empty($map['CustomerVSwitchIds'])) {
                $model->customerVSwitchIds = [];
                $n1 = 0;
                foreach ($map['CustomerVSwitchIds'] as $item1) {
                    $model->customerVSwitchIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['CustomerVpcId'])) {
            $model->customerVpcId = $map['CustomerVpcId'];
        }

        if (isset($map['CustomerVpcRegion'])) {
            $model->customerVpcRegion = $map['CustomerVpcRegion'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['ProbeTargets'])) {
            if (!empty($map['ProbeTargets'])) {
                $model->probeTargets = [];
                $n1 = 0;
                foreach ($map['ProbeTargets'] as $item1) {
                    $model->probeTargets[$n1] = probeTargets::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['SecurityGroupHintIds'])) {
            if (!empty($map['SecurityGroupHintIds'])) {
                $model->securityGroupHintIds = [];
                $n1 = 0;
                foreach ($map['SecurityGroupHintIds'] as $item1) {
                    $model->securityGroupHintIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['TestSubnetMode'])) {
            $model->testSubnetMode = $map['TestSubnetMode'];
        }

        return $model;
    }
}
