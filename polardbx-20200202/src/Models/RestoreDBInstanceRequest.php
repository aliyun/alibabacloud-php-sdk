<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardbx\V20200202\Models;

use AlibabaCloud\Dara\Model;

class RestoreDBInstanceRequest extends Model
{
    /**
     * @var bool
     */
    public $autoRenew;

    /**
     * @var string
     */
    public $backupSetId;

    /**
     * @var string
     */
    public $backupSetRegion;

    /**
     * @var string
     */
    public $CNNodeCount;

    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $cloneInstanceName;

    /**
     * @var string
     */
    public $cnClass;

    /**
     * @var string
     */
    public $DBNodeClass;

    /**
     * @var int
     */
    public $DBNodeCount;

    /**
     * @var string
     */
    public $DNNodeCount;

    /**
     * @var string
     */
    public $dnClass;

    /**
     * @var string
     */
    public $engineVersion;

    /**
     * @var string
     */
    public $gdnRole;

    /**
     * @var string
     */
    public $networkType;

    /**
     * @var string
     */
    public $payType;

    /**
     * @var string
     */
    public $period;

    /**
     * @var string
     */
    public $primaryZone;

    /**
     * @var string
     */
    public $recoveryTypeCode;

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
    public $restoreTime;

    /**
     * @var string
     */
    public $secondaryZone;

    /**
     * @var string
     */
    public $series;

    /**
     * @var string
     */
    public $serverlessConfiguration;

    /**
     * @var string
     */
    public $sourceInstanceRegion;

    /**
     * @var string
     */
    public $storageType;

    /**
     * @var string
     */
    public $targetMode;

    /**
     * @var string
     */
    public $tertiaryZone;

    /**
     * @var string
     */
    public $topologyType;

    /**
     * @var int
     */
    public $usedTime;

    /**
     * @var string
     */
    public $VPCId;

    /**
     * @var string
     */
    public $vSwitchId;

    /**
     * @var string
     */
    public $zoneId;
    protected $_name = [
        'autoRenew' => 'AutoRenew',
        'backupSetId' => 'BackupSetId',
        'backupSetRegion' => 'BackupSetRegion',
        'CNNodeCount' => 'CNNodeCount',
        'clientToken' => 'ClientToken',
        'cloneInstanceName' => 'CloneInstanceName',
        'cnClass' => 'CnClass',
        'DBNodeClass' => 'DBNodeClass',
        'DBNodeCount' => 'DBNodeCount',
        'DNNodeCount' => 'DNNodeCount',
        'dnClass' => 'DnClass',
        'engineVersion' => 'EngineVersion',
        'gdnRole' => 'GdnRole',
        'networkType' => 'NetworkType',
        'payType' => 'PayType',
        'period' => 'Period',
        'primaryZone' => 'PrimaryZone',
        'recoveryTypeCode' => 'RecoveryTypeCode',
        'regionId' => 'RegionId',
        'resourceGroupId' => 'ResourceGroupId',
        'restoreTime' => 'RestoreTime',
        'secondaryZone' => 'SecondaryZone',
        'series' => 'Series',
        'serverlessConfiguration' => 'ServerlessConfiguration',
        'sourceInstanceRegion' => 'SourceInstanceRegion',
        'storageType' => 'StorageType',
        'targetMode' => 'TargetMode',
        'tertiaryZone' => 'TertiaryZone',
        'topologyType' => 'TopologyType',
        'usedTime' => 'UsedTime',
        'VPCId' => 'VPCId',
        'vSwitchId' => 'VSwitchId',
        'zoneId' => 'ZoneId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->autoRenew) {
            $res['AutoRenew'] = $this->autoRenew;
        }

        if (null !== $this->backupSetId) {
            $res['BackupSetId'] = $this->backupSetId;
        }

        if (null !== $this->backupSetRegion) {
            $res['BackupSetRegion'] = $this->backupSetRegion;
        }

        if (null !== $this->CNNodeCount) {
            $res['CNNodeCount'] = $this->CNNodeCount;
        }

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->cloneInstanceName) {
            $res['CloneInstanceName'] = $this->cloneInstanceName;
        }

        if (null !== $this->cnClass) {
            $res['CnClass'] = $this->cnClass;
        }

        if (null !== $this->DBNodeClass) {
            $res['DBNodeClass'] = $this->DBNodeClass;
        }

        if (null !== $this->DBNodeCount) {
            $res['DBNodeCount'] = $this->DBNodeCount;
        }

        if (null !== $this->DNNodeCount) {
            $res['DNNodeCount'] = $this->DNNodeCount;
        }

        if (null !== $this->dnClass) {
            $res['DnClass'] = $this->dnClass;
        }

        if (null !== $this->engineVersion) {
            $res['EngineVersion'] = $this->engineVersion;
        }

        if (null !== $this->gdnRole) {
            $res['GdnRole'] = $this->gdnRole;
        }

        if (null !== $this->networkType) {
            $res['NetworkType'] = $this->networkType;
        }

        if (null !== $this->payType) {
            $res['PayType'] = $this->payType;
        }

        if (null !== $this->period) {
            $res['Period'] = $this->period;
        }

        if (null !== $this->primaryZone) {
            $res['PrimaryZone'] = $this->primaryZone;
        }

        if (null !== $this->recoveryTypeCode) {
            $res['RecoveryTypeCode'] = $this->recoveryTypeCode;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->resourceGroupId) {
            $res['ResourceGroupId'] = $this->resourceGroupId;
        }

        if (null !== $this->restoreTime) {
            $res['RestoreTime'] = $this->restoreTime;
        }

        if (null !== $this->secondaryZone) {
            $res['SecondaryZone'] = $this->secondaryZone;
        }

        if (null !== $this->series) {
            $res['Series'] = $this->series;
        }

        if (null !== $this->serverlessConfiguration) {
            $res['ServerlessConfiguration'] = $this->serverlessConfiguration;
        }

        if (null !== $this->sourceInstanceRegion) {
            $res['SourceInstanceRegion'] = $this->sourceInstanceRegion;
        }

        if (null !== $this->storageType) {
            $res['StorageType'] = $this->storageType;
        }

        if (null !== $this->targetMode) {
            $res['TargetMode'] = $this->targetMode;
        }

        if (null !== $this->tertiaryZone) {
            $res['TertiaryZone'] = $this->tertiaryZone;
        }

        if (null !== $this->topologyType) {
            $res['TopologyType'] = $this->topologyType;
        }

        if (null !== $this->usedTime) {
            $res['UsedTime'] = $this->usedTime;
        }

        if (null !== $this->VPCId) {
            $res['VPCId'] = $this->VPCId;
        }

        if (null !== $this->vSwitchId) {
            $res['VSwitchId'] = $this->vSwitchId;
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
        if (isset($map['AutoRenew'])) {
            $model->autoRenew = $map['AutoRenew'];
        }

        if (isset($map['BackupSetId'])) {
            $model->backupSetId = $map['BackupSetId'];
        }

        if (isset($map['BackupSetRegion'])) {
            $model->backupSetRegion = $map['BackupSetRegion'];
        }

        if (isset($map['CNNodeCount'])) {
            $model->CNNodeCount = $map['CNNodeCount'];
        }

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['CloneInstanceName'])) {
            $model->cloneInstanceName = $map['CloneInstanceName'];
        }

        if (isset($map['CnClass'])) {
            $model->cnClass = $map['CnClass'];
        }

        if (isset($map['DBNodeClass'])) {
            $model->DBNodeClass = $map['DBNodeClass'];
        }

        if (isset($map['DBNodeCount'])) {
            $model->DBNodeCount = $map['DBNodeCount'];
        }

        if (isset($map['DNNodeCount'])) {
            $model->DNNodeCount = $map['DNNodeCount'];
        }

        if (isset($map['DnClass'])) {
            $model->dnClass = $map['DnClass'];
        }

        if (isset($map['EngineVersion'])) {
            $model->engineVersion = $map['EngineVersion'];
        }

        if (isset($map['GdnRole'])) {
            $model->gdnRole = $map['GdnRole'];
        }

        if (isset($map['NetworkType'])) {
            $model->networkType = $map['NetworkType'];
        }

        if (isset($map['PayType'])) {
            $model->payType = $map['PayType'];
        }

        if (isset($map['Period'])) {
            $model->period = $map['Period'];
        }

        if (isset($map['PrimaryZone'])) {
            $model->primaryZone = $map['PrimaryZone'];
        }

        if (isset($map['RecoveryTypeCode'])) {
            $model->recoveryTypeCode = $map['RecoveryTypeCode'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['ResourceGroupId'])) {
            $model->resourceGroupId = $map['ResourceGroupId'];
        }

        if (isset($map['RestoreTime'])) {
            $model->restoreTime = $map['RestoreTime'];
        }

        if (isset($map['SecondaryZone'])) {
            $model->secondaryZone = $map['SecondaryZone'];
        }

        if (isset($map['Series'])) {
            $model->series = $map['Series'];
        }

        if (isset($map['ServerlessConfiguration'])) {
            $model->serverlessConfiguration = $map['ServerlessConfiguration'];
        }

        if (isset($map['SourceInstanceRegion'])) {
            $model->sourceInstanceRegion = $map['SourceInstanceRegion'];
        }

        if (isset($map['StorageType'])) {
            $model->storageType = $map['StorageType'];
        }

        if (isset($map['TargetMode'])) {
            $model->targetMode = $map['TargetMode'];
        }

        if (isset($map['TertiaryZone'])) {
            $model->tertiaryZone = $map['TertiaryZone'];
        }

        if (isset($map['TopologyType'])) {
            $model->topologyType = $map['TopologyType'];
        }

        if (isset($map['UsedTime'])) {
            $model->usedTime = $map['UsedTime'];
        }

        if (isset($map['VPCId'])) {
            $model->VPCId = $map['VPCId'];
        }

        if (isset($map['VSwitchId'])) {
            $model->vSwitchId = $map['VSwitchId'];
        }

        if (isset($map['ZoneId'])) {
            $model->zoneId = $map['ZoneId'];
        }

        return $model;
    }
}
