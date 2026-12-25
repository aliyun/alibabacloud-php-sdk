<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsenterprise\V20181101\Models\DescribeDifyAttributeResponseBody;

use AlibabaCloud\Dara\Model;

class root extends Model
{
    /**
     * @var string
     */
    public $appType;

    /**
     * @var string
     */
    public $appUuid;

    /**
     * @var string
     */
    public $backupVSwitchId;

    /**
     * @var string
     */
    public $billingInstanceId;

    /**
     * @var string
     */
    public $chargeType;

    /**
     * @var string
     */
    public $dbManageType;

    /**
     * @var int
     */
    public $dbResourceId;

    /**
     * @var string
     */
    public $dbResourceName;

    /**
     * @var string
     */
    public $dbResourceSpec;

    /**
     * @var string
     */
    public $difyInstanceId;

    /**
     * @var string
     */
    public $difyInstanceName;

    /**
     * @var string
     */
    public $edition;

    /**
     * @var int
     */
    public $expireTime;

    /**
     * @var int
     */
    public $kvStoreResourceId;

    /**
     * @var string
     */
    public $kvStoreResourceName;

    /**
     * @var string
     */
    public $kvStoreResourceSpec;

    /**
     * @var string
     */
    public $majorVersion;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $replicas;

    /**
     * @var string
     */
    public $resourceQuota;

    /**
     * @var string
     */
    public $securityGroupId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $storageType;

    /**
     * @var string
     */
    public $vSwitchId;

    /**
     * @var int
     */
    public $vectordbResourceId;

    /**
     * @var string
     */
    public $vectordbResourceName;

    /**
     * @var string
     */
    public $vectordbResourceSpec;

    /**
     * @var string
     */
    public $vpcId;

    /**
     * @var string
     */
    public $workspaceId;

    /**
     * @var string
     */
    public $zoneId;
    protected $_name = [
        'appType' => 'AppType',
        'appUuid' => 'AppUuid',
        'backupVSwitchId' => 'BackupVSwitchId',
        'billingInstanceId' => 'BillingInstanceId',
        'chargeType' => 'ChargeType',
        'dbManageType' => 'DbManageType',
        'dbResourceId' => 'DbResourceId',
        'dbResourceName' => 'DbResourceName',
        'dbResourceSpec' => 'DbResourceSpec',
        'difyInstanceId' => 'DifyInstanceId',
        'difyInstanceName' => 'DifyInstanceName',
        'edition' => 'Edition',
        'expireTime' => 'ExpireTime',
        'kvStoreResourceId' => 'KvStoreResourceId',
        'kvStoreResourceName' => 'KvStoreResourceName',
        'kvStoreResourceSpec' => 'KvStoreResourceSpec',
        'majorVersion' => 'MajorVersion',
        'regionId' => 'RegionId',
        'replicas' => 'Replicas',
        'resourceQuota' => 'ResourceQuota',
        'securityGroupId' => 'SecurityGroupId',
        'status' => 'Status',
        'storageType' => 'StorageType',
        'vSwitchId' => 'VSwitchId',
        'vectordbResourceId' => 'VectordbResourceId',
        'vectordbResourceName' => 'VectordbResourceName',
        'vectordbResourceSpec' => 'VectordbResourceSpec',
        'vpcId' => 'VpcId',
        'workspaceId' => 'WorkspaceId',
        'zoneId' => 'ZoneId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appType) {
            $res['AppType'] = $this->appType;
        }

        if (null !== $this->appUuid) {
            $res['AppUuid'] = $this->appUuid;
        }

        if (null !== $this->backupVSwitchId) {
            $res['BackupVSwitchId'] = $this->backupVSwitchId;
        }

        if (null !== $this->billingInstanceId) {
            $res['BillingInstanceId'] = $this->billingInstanceId;
        }

        if (null !== $this->chargeType) {
            $res['ChargeType'] = $this->chargeType;
        }

        if (null !== $this->dbManageType) {
            $res['DbManageType'] = $this->dbManageType;
        }

        if (null !== $this->dbResourceId) {
            $res['DbResourceId'] = $this->dbResourceId;
        }

        if (null !== $this->dbResourceName) {
            $res['DbResourceName'] = $this->dbResourceName;
        }

        if (null !== $this->dbResourceSpec) {
            $res['DbResourceSpec'] = $this->dbResourceSpec;
        }

        if (null !== $this->difyInstanceId) {
            $res['DifyInstanceId'] = $this->difyInstanceId;
        }

        if (null !== $this->difyInstanceName) {
            $res['DifyInstanceName'] = $this->difyInstanceName;
        }

        if (null !== $this->edition) {
            $res['Edition'] = $this->edition;
        }

        if (null !== $this->expireTime) {
            $res['ExpireTime'] = $this->expireTime;
        }

        if (null !== $this->kvStoreResourceId) {
            $res['KvStoreResourceId'] = $this->kvStoreResourceId;
        }

        if (null !== $this->kvStoreResourceName) {
            $res['KvStoreResourceName'] = $this->kvStoreResourceName;
        }

        if (null !== $this->kvStoreResourceSpec) {
            $res['KvStoreResourceSpec'] = $this->kvStoreResourceSpec;
        }

        if (null !== $this->majorVersion) {
            $res['MajorVersion'] = $this->majorVersion;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->replicas) {
            $res['Replicas'] = $this->replicas;
        }

        if (null !== $this->resourceQuota) {
            $res['ResourceQuota'] = $this->resourceQuota;
        }

        if (null !== $this->securityGroupId) {
            $res['SecurityGroupId'] = $this->securityGroupId;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->storageType) {
            $res['StorageType'] = $this->storageType;
        }

        if (null !== $this->vSwitchId) {
            $res['VSwitchId'] = $this->vSwitchId;
        }

        if (null !== $this->vectordbResourceId) {
            $res['VectordbResourceId'] = $this->vectordbResourceId;
        }

        if (null !== $this->vectordbResourceName) {
            $res['VectordbResourceName'] = $this->vectordbResourceName;
        }

        if (null !== $this->vectordbResourceSpec) {
            $res['VectordbResourceSpec'] = $this->vectordbResourceSpec;
        }

        if (null !== $this->vpcId) {
            $res['VpcId'] = $this->vpcId;
        }

        if (null !== $this->workspaceId) {
            $res['WorkspaceId'] = $this->workspaceId;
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
        if (isset($map['AppType'])) {
            $model->appType = $map['AppType'];
        }

        if (isset($map['AppUuid'])) {
            $model->appUuid = $map['AppUuid'];
        }

        if (isset($map['BackupVSwitchId'])) {
            $model->backupVSwitchId = $map['BackupVSwitchId'];
        }

        if (isset($map['BillingInstanceId'])) {
            $model->billingInstanceId = $map['BillingInstanceId'];
        }

        if (isset($map['ChargeType'])) {
            $model->chargeType = $map['ChargeType'];
        }

        if (isset($map['DbManageType'])) {
            $model->dbManageType = $map['DbManageType'];
        }

        if (isset($map['DbResourceId'])) {
            $model->dbResourceId = $map['DbResourceId'];
        }

        if (isset($map['DbResourceName'])) {
            $model->dbResourceName = $map['DbResourceName'];
        }

        if (isset($map['DbResourceSpec'])) {
            $model->dbResourceSpec = $map['DbResourceSpec'];
        }

        if (isset($map['DifyInstanceId'])) {
            $model->difyInstanceId = $map['DifyInstanceId'];
        }

        if (isset($map['DifyInstanceName'])) {
            $model->difyInstanceName = $map['DifyInstanceName'];
        }

        if (isset($map['Edition'])) {
            $model->edition = $map['Edition'];
        }

        if (isset($map['ExpireTime'])) {
            $model->expireTime = $map['ExpireTime'];
        }

        if (isset($map['KvStoreResourceId'])) {
            $model->kvStoreResourceId = $map['KvStoreResourceId'];
        }

        if (isset($map['KvStoreResourceName'])) {
            $model->kvStoreResourceName = $map['KvStoreResourceName'];
        }

        if (isset($map['KvStoreResourceSpec'])) {
            $model->kvStoreResourceSpec = $map['KvStoreResourceSpec'];
        }

        if (isset($map['MajorVersion'])) {
            $model->majorVersion = $map['MajorVersion'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['Replicas'])) {
            $model->replicas = $map['Replicas'];
        }

        if (isset($map['ResourceQuota'])) {
            $model->resourceQuota = $map['ResourceQuota'];
        }

        if (isset($map['SecurityGroupId'])) {
            $model->securityGroupId = $map['SecurityGroupId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['StorageType'])) {
            $model->storageType = $map['StorageType'];
        }

        if (isset($map['VSwitchId'])) {
            $model->vSwitchId = $map['VSwitchId'];
        }

        if (isset($map['VectordbResourceId'])) {
            $model->vectordbResourceId = $map['VectordbResourceId'];
        }

        if (isset($map['VectordbResourceName'])) {
            $model->vectordbResourceName = $map['VectordbResourceName'];
        }

        if (isset($map['VectordbResourceSpec'])) {
            $model->vectordbResourceSpec = $map['VectordbResourceSpec'];
        }

        if (isset($map['VpcId'])) {
            $model->vpcId = $map['VpcId'];
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        if (isset($map['ZoneId'])) {
            $model->zoneId = $map['ZoneId'];
        }

        return $model;
    }
}
