<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;

class CreateWorkspaceShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $customerVSwitchIdsShrink;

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
     * @var string
     */
    public $probeTargetsShrink;

    /**
     * @var string
     */
    public $securityGroupHintIdsShrink;

    /**
     * @var string
     */
    public $testSubnetMode;
    protected $_name = [
        'clientToken' => 'ClientToken',
        'customerVSwitchIdsShrink' => 'CustomerVSwitchIds',
        'customerVpcId' => 'CustomerVpcId',
        'customerVpcRegion' => 'CustomerVpcRegion',
        'description' => 'Description',
        'name' => 'Name',
        'probeTargetsShrink' => 'ProbeTargets',
        'securityGroupHintIdsShrink' => 'SecurityGroupHintIds',
        'testSubnetMode' => 'TestSubnetMode',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->customerVSwitchIdsShrink) {
            $res['CustomerVSwitchIds'] = $this->customerVSwitchIdsShrink;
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

        if (null !== $this->probeTargetsShrink) {
            $res['ProbeTargets'] = $this->probeTargetsShrink;
        }

        if (null !== $this->securityGroupHintIdsShrink) {
            $res['SecurityGroupHintIds'] = $this->securityGroupHintIdsShrink;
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
            $model->customerVSwitchIdsShrink = $map['CustomerVSwitchIds'];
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
            $model->probeTargetsShrink = $map['ProbeTargets'];
        }

        if (isset($map['SecurityGroupHintIds'])) {
            $model->securityGroupHintIdsShrink = $map['SecurityGroupHintIds'];
        }

        if (isset($map['TestSubnetMode'])) {
            $model->testSubnetMode = $map['TestSubnetMode'];
        }

        return $model;
    }
}
