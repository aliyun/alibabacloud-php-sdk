<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\capabilities;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\limits;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\privateNetworkSetup;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\provisioning;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetWorkspaceResponseBody\data\testNetwork;

class data extends Model
{
    /**
     * @var capabilities
     */
    public $capabilities;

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
     * @var limits
     */
    public $limits;

    /**
     * @var string
     */
    public $name;

    /**
     * @var privateNetworkSetup
     */
    public $privateNetworkSetup;

    /**
     * @var provisioning
     */
    public $provisioning;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $revision;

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
        'capabilities' => 'Capabilities',
        'customerVpcId' => 'CustomerVpcId',
        'customerVpcRegion' => 'CustomerVpcRegion',
        'description' => 'Description',
        'limits' => 'Limits',
        'name' => 'Name',
        'privateNetworkSetup' => 'PrivateNetworkSetup',
        'provisioning' => 'Provisioning',
        'regionId' => 'RegionId',
        'revision' => 'Revision',
        'runtimeStatus' => 'RuntimeStatus',
        'testNetwork' => 'TestNetwork',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        if (null !== $this->capabilities) {
            $this->capabilities->validate();
        }
        if (null !== $this->limits) {
            $this->limits->validate();
        }
        if (null !== $this->privateNetworkSetup) {
            $this->privateNetworkSetup->validate();
        }
        if (null !== $this->provisioning) {
            $this->provisioning->validate();
        }
        if (null !== $this->testNetwork) {
            $this->testNetwork->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->capabilities) {
            $res['Capabilities'] = null !== $this->capabilities ? $this->capabilities->toArray($noStream) : $this->capabilities;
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

        if (null !== $this->limits) {
            $res['Limits'] = null !== $this->limits ? $this->limits->toArray($noStream) : $this->limits;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->privateNetworkSetup) {
            $res['PrivateNetworkSetup'] = null !== $this->privateNetworkSetup ? $this->privateNetworkSetup->toArray($noStream) : $this->privateNetworkSetup;
        }

        if (null !== $this->provisioning) {
            $res['Provisioning'] = null !== $this->provisioning ? $this->provisioning->toArray($noStream) : $this->provisioning;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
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
        if (isset($map['Capabilities'])) {
            $model->capabilities = capabilities::fromMap($map['Capabilities']);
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

        if (isset($map['Limits'])) {
            $model->limits = limits::fromMap($map['Limits']);
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['PrivateNetworkSetup'])) {
            $model->privateNetworkSetup = privateNetworkSetup::fromMap($map['PrivateNetworkSetup']);
        }

        if (isset($map['Provisioning'])) {
            $model->provisioning = provisioning::fromMap($map['Provisioning']);
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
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
