<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseInstanceAttributeResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseInstanceAttributeResponseBody\data\multiZones;

class data extends Model
{
    /**
     * @var string
     */
    public $aiGatewayInstanceName;

    /**
     * @var string
     */
    public $chargeType;

    /**
     * @var string
     */
    public $clickhouseDatabase;

    /**
     * @var string
     */
    public $clickhouseInstanceId;

    /**
     * @var string
     */
    public $clickhouseInstanceType;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $DBInstanceId;

    /**
     * @var string
     */
    public $deploySchema;

    /**
     * @var string
     */
    public $description;

    /**
     * @var bool
     */
    public $disableSignup;

    /**
     * @var bool
     */
    public $disableUsernamePassword;

    /**
     * @var string
     */
    public $engine;

    /**
     * @var string
     */
    public $engineVersion;

    /**
     * @var string
     */
    public $expireTime;

    /**
     * @var string
     */
    public $instanceClass;

    /**
     * @var string
     */
    public $latestEngineMinorVersion;

    /**
     * @var string
     */
    public $lockMode;

    /**
     * @var string
     */
    public $lockReason;

    /**
     * @var string
     */
    public $loginEndpointType;

    /**
     * @var string
     */
    public $maintainEndTime;

    /**
     * @var string
     */
    public $maintainStartTime;

    /**
     * @var multiZones[]
     */
    public $multiZones;

    /**
     * @var int
     */
    public $nodeCount;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $resourceGroupId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $upgradeSwitchTime;

    /**
     * @var string
     */
    public $vSwitchId;

    /**
     * @var string
     */
    public $vpcId;

    /**
     * @var string
     */
    public $zoneId;
    protected $_name = [
        'aiGatewayInstanceName' => 'AiGatewayInstanceName',
        'chargeType' => 'ChargeType',
        'clickhouseDatabase' => 'ClickhouseDatabase',
        'clickhouseInstanceId' => 'ClickhouseInstanceId',
        'clickhouseInstanceType' => 'ClickhouseInstanceType',
        'createTime' => 'CreateTime',
        'DBInstanceId' => 'DBInstanceId',
        'deploySchema' => 'DeploySchema',
        'description' => 'Description',
        'disableSignup' => 'DisableSignup',
        'disableUsernamePassword' => 'DisableUsernamePassword',
        'engine' => 'Engine',
        'engineVersion' => 'EngineVersion',
        'expireTime' => 'ExpireTime',
        'instanceClass' => 'InstanceClass',
        'latestEngineMinorVersion' => 'LatestEngineMinorVersion',
        'lockMode' => 'LockMode',
        'lockReason' => 'LockReason',
        'loginEndpointType' => 'LoginEndpointType',
        'maintainEndTime' => 'MaintainEndTime',
        'maintainStartTime' => 'MaintainStartTime',
        'multiZones' => 'MultiZones',
        'nodeCount' => 'NodeCount',
        'regionId' => 'RegionId',
        'resourceGroupId' => 'ResourceGroupId',
        'status' => 'Status',
        'upgradeSwitchTime' => 'UpgradeSwitchTime',
        'vSwitchId' => 'VSwitchId',
        'vpcId' => 'VpcId',
        'zoneId' => 'ZoneId',
    ];

    public function validate()
    {
        if (\is_array($this->multiZones)) {
            Model::validateArray($this->multiZones);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aiGatewayInstanceName) {
            $res['AiGatewayInstanceName'] = $this->aiGatewayInstanceName;
        }

        if (null !== $this->chargeType) {
            $res['ChargeType'] = $this->chargeType;
        }

        if (null !== $this->clickhouseDatabase) {
            $res['ClickhouseDatabase'] = $this->clickhouseDatabase;
        }

        if (null !== $this->clickhouseInstanceId) {
            $res['ClickhouseInstanceId'] = $this->clickhouseInstanceId;
        }

        if (null !== $this->clickhouseInstanceType) {
            $res['ClickhouseInstanceType'] = $this->clickhouseInstanceType;
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->DBInstanceId) {
            $res['DBInstanceId'] = $this->DBInstanceId;
        }

        if (null !== $this->deploySchema) {
            $res['DeploySchema'] = $this->deploySchema;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->disableSignup) {
            $res['DisableSignup'] = $this->disableSignup;
        }

        if (null !== $this->disableUsernamePassword) {
            $res['DisableUsernamePassword'] = $this->disableUsernamePassword;
        }

        if (null !== $this->engine) {
            $res['Engine'] = $this->engine;
        }

        if (null !== $this->engineVersion) {
            $res['EngineVersion'] = $this->engineVersion;
        }

        if (null !== $this->expireTime) {
            $res['ExpireTime'] = $this->expireTime;
        }

        if (null !== $this->instanceClass) {
            $res['InstanceClass'] = $this->instanceClass;
        }

        if (null !== $this->latestEngineMinorVersion) {
            $res['LatestEngineMinorVersion'] = $this->latestEngineMinorVersion;
        }

        if (null !== $this->lockMode) {
            $res['LockMode'] = $this->lockMode;
        }

        if (null !== $this->lockReason) {
            $res['LockReason'] = $this->lockReason;
        }

        if (null !== $this->loginEndpointType) {
            $res['LoginEndpointType'] = $this->loginEndpointType;
        }

        if (null !== $this->maintainEndTime) {
            $res['MaintainEndTime'] = $this->maintainEndTime;
        }

        if (null !== $this->maintainStartTime) {
            $res['MaintainStartTime'] = $this->maintainStartTime;
        }

        if (null !== $this->multiZones) {
            if (\is_array($this->multiZones)) {
                $res['MultiZones'] = [];
                $n1 = 0;
                foreach ($this->multiZones as $item1) {
                    $res['MultiZones'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->nodeCount) {
            $res['NodeCount'] = $this->nodeCount;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->resourceGroupId) {
            $res['ResourceGroupId'] = $this->resourceGroupId;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->upgradeSwitchTime) {
            $res['UpgradeSwitchTime'] = $this->upgradeSwitchTime;
        }

        if (null !== $this->vSwitchId) {
            $res['VSwitchId'] = $this->vSwitchId;
        }

        if (null !== $this->vpcId) {
            $res['VpcId'] = $this->vpcId;
        }

        if (null !== $this->zoneId) {
            $res['ZoneId'] = $this->zoneId;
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
        if (isset($map['AiGatewayInstanceName'])) {
            $model->aiGatewayInstanceName = $map['AiGatewayInstanceName'];
        }

        if (isset($map['ChargeType'])) {
            $model->chargeType = $map['ChargeType'];
        }

        if (isset($map['ClickhouseDatabase'])) {
            $model->clickhouseDatabase = $map['ClickhouseDatabase'];
        }

        if (isset($map['ClickhouseInstanceId'])) {
            $model->clickhouseInstanceId = $map['ClickhouseInstanceId'];
        }

        if (isset($map['ClickhouseInstanceType'])) {
            $model->clickhouseInstanceType = $map['ClickhouseInstanceType'];
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['DBInstanceId'])) {
            $model->DBInstanceId = $map['DBInstanceId'];
        }

        if (isset($map['DeploySchema'])) {
            $model->deploySchema = $map['DeploySchema'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['DisableSignup'])) {
            $model->disableSignup = $map['DisableSignup'];
        }

        if (isset($map['DisableUsernamePassword'])) {
            $model->disableUsernamePassword = $map['DisableUsernamePassword'];
        }

        if (isset($map['Engine'])) {
            $model->engine = $map['Engine'];
        }

        if (isset($map['EngineVersion'])) {
            $model->engineVersion = $map['EngineVersion'];
        }

        if (isset($map['ExpireTime'])) {
            $model->expireTime = $map['ExpireTime'];
        }

        if (isset($map['InstanceClass'])) {
            $model->instanceClass = $map['InstanceClass'];
        }

        if (isset($map['LatestEngineMinorVersion'])) {
            $model->latestEngineMinorVersion = $map['LatestEngineMinorVersion'];
        }

        if (isset($map['LockMode'])) {
            $model->lockMode = $map['LockMode'];
        }

        if (isset($map['LockReason'])) {
            $model->lockReason = $map['LockReason'];
        }

        if (isset($map['LoginEndpointType'])) {
            $model->loginEndpointType = $map['LoginEndpointType'];
        }

        if (isset($map['MaintainEndTime'])) {
            $model->maintainEndTime = $map['MaintainEndTime'];
        }

        if (isset($map['MaintainStartTime'])) {
            $model->maintainStartTime = $map['MaintainStartTime'];
        }

        if (isset($map['MultiZones'])) {
            if (!empty($map['MultiZones'])) {
                $model->multiZones = [];
                $n1 = 0;
                foreach ($map['MultiZones'] as $item1) {
                    $model->multiZones[$n1] = multiZones::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['NodeCount'])) {
            $model->nodeCount = $map['NodeCount'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['ResourceGroupId'])) {
            $model->resourceGroupId = $map['ResourceGroupId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['UpgradeSwitchTime'])) {
            $model->upgradeSwitchTime = $map['UpgradeSwitchTime'];
        }

        if (isset($map['VSwitchId'])) {
            $model->vSwitchId = $map['VSwitchId'];
        }

        if (isset($map['VpcId'])) {
            $model->vpcId = $map['VpcId'];
        }

        if (isset($map['ZoneId'])) {
            $model->zoneId = $map['ZoneId'];
        }

        return $model;
    }
}
