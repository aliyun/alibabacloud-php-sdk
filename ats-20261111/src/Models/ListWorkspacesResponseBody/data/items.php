<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\ListWorkspacesResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\ListWorkspacesResponseBody\data\items\testNetwork;

class items extends Model
{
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
    public $regionId;

    /**
     * @var string
     */
    public $runtimeStatus;

    /**
     * @var testNetwork
     */
    public $testNetwork;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'customerVpcId' => 'CustomerVpcId',
        'customerVpcRegion' => 'CustomerVpcRegion',
        'description' => 'Description',
        'name' => 'Name',
        'regionId' => 'RegionId',
        'runtimeStatus' => 'RuntimeStatus',
        'testNetwork' => 'TestNetwork',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        if (null !== $this->testNetwork) {
            $this->testNetwork->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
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

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->runtimeStatus) {
            $res['RuntimeStatus'] = $this->runtimeStatus;
        }

        if (null !== $this->testNetwork) {
            $res['TestNetwork'] = null !== $this->testNetwork ? $this->testNetwork->toArray($noStream) : $this->testNetwork;
        }

        if (null !== $this->workspaceId) {
            $res['WorkspaceId'] = $this->workspaceId;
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

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['RuntimeStatus'])) {
            $model->runtimeStatus = $map['RuntimeStatus'];
        }

        if (isset($map['TestNetwork'])) {
            $model->testNetwork = testNetwork::fromMap($map['TestNetwork']);
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
