<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Gpdb\V20160503\Models;

use AlibabaCloud\Dara\Model;

class GetSupabaseProjectResponseBody extends Model
{
    /**
     * @var string
     */
    public $appliedIdleTimeHours;

    /**
     * @var string
     */
    public $autoScale;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $DBSecurityIpList;

    /**
     * @var string
     */
    public $dashboardPassword;

    /**
     * @var string
     */
    public $dashboardUserName;

    /**
     * @var string
     */
    public $diskPerformanceLevel;

    /**
     * @var float
     */
    public $elasticMaxCu;

    /**
     * @var float
     */
    public $elasticMinCu;

    /**
     * @var bool
     */
    public $enableDynamicElastic;

    /**
     * @var bool
     */
    public $enableHA;

    /**
     * @var bool
     */
    public $enableMultiTenant;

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
    public $eni;

    /**
     * @var string
     */
    public $instanceVersion;

    /**
     * @var string
     */
    public $lightweight;

    /**
     * @var string
     */
    public $payType;

    /**
     * @var string
     */
    public $privateConnectUrl;

    /**
     * @var string
     */
    public $projectDescription;

    /**
     * @var string
     */
    public $projectId;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var string
     */
    public $projectSpec;

    /**
     * @var string
     */
    public $publicConnectUrl;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $securityIpList;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int
     */
    public $storageSize;

    /**
     * @var string
     */
    public $storageType;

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
        'appliedIdleTimeHours' => 'AppliedIdleTimeHours',
        'autoScale' => 'AutoScale',
        'createTime' => 'CreateTime',
        'DBSecurityIpList' => 'DBSecurityIpList',
        'dashboardPassword' => 'DashboardPassword',
        'dashboardUserName' => 'DashboardUserName',
        'diskPerformanceLevel' => 'DiskPerformanceLevel',
        'elasticMaxCu' => 'ElasticMaxCu',
        'elasticMinCu' => 'ElasticMinCu',
        'enableDynamicElastic' => 'EnableDynamicElastic',
        'enableHA' => 'EnableHA',
        'enableMultiTenant' => 'EnableMultiTenant',
        'engine' => 'Engine',
        'engineVersion' => 'EngineVersion',
        'eni' => 'Eni',
        'instanceVersion' => 'InstanceVersion',
        'lightweight' => 'Lightweight',
        'payType' => 'PayType',
        'privateConnectUrl' => 'PrivateConnectUrl',
        'projectDescription' => 'ProjectDescription',
        'projectId' => 'ProjectId',
        'projectName' => 'ProjectName',
        'projectSpec' => 'ProjectSpec',
        'publicConnectUrl' => 'PublicConnectUrl',
        'regionId' => 'RegionId',
        'requestId' => 'RequestId',
        'securityIpList' => 'SecurityIpList',
        'status' => 'Status',
        'storageSize' => 'StorageSize',
        'storageType' => 'StorageType',
        'vSwitchId' => 'VSwitchId',
        'vpcId' => 'VpcId',
        'zoneId' => 'ZoneId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appliedIdleTimeHours) {
            $res['AppliedIdleTimeHours'] = $this->appliedIdleTimeHours;
        }

        if (null !== $this->autoScale) {
            $res['AutoScale'] = $this->autoScale;
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->DBSecurityIpList) {
            $res['DBSecurityIpList'] = $this->DBSecurityIpList;
        }

        if (null !== $this->dashboardPassword) {
            $res['DashboardPassword'] = $this->dashboardPassword;
        }

        if (null !== $this->dashboardUserName) {
            $res['DashboardUserName'] = $this->dashboardUserName;
        }

        if (null !== $this->diskPerformanceLevel) {
            $res['DiskPerformanceLevel'] = $this->diskPerformanceLevel;
        }

        if (null !== $this->elasticMaxCu) {
            $res['ElasticMaxCu'] = $this->elasticMaxCu;
        }

        if (null !== $this->elasticMinCu) {
            $res['ElasticMinCu'] = $this->elasticMinCu;
        }

        if (null !== $this->enableDynamicElastic) {
            $res['EnableDynamicElastic'] = $this->enableDynamicElastic;
        }

        if (null !== $this->enableHA) {
            $res['EnableHA'] = $this->enableHA;
        }

        if (null !== $this->enableMultiTenant) {
            $res['EnableMultiTenant'] = $this->enableMultiTenant;
        }

        if (null !== $this->engine) {
            $res['Engine'] = $this->engine;
        }

        if (null !== $this->engineVersion) {
            $res['EngineVersion'] = $this->engineVersion;
        }

        if (null !== $this->eni) {
            $res['Eni'] = $this->eni;
        }

        if (null !== $this->instanceVersion) {
            $res['InstanceVersion'] = $this->instanceVersion;
        }

        if (null !== $this->lightweight) {
            $res['Lightweight'] = $this->lightweight;
        }

        if (null !== $this->payType) {
            $res['PayType'] = $this->payType;
        }

        if (null !== $this->privateConnectUrl) {
            $res['PrivateConnectUrl'] = $this->privateConnectUrl;
        }

        if (null !== $this->projectDescription) {
            $res['ProjectDescription'] = $this->projectDescription;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->projectName) {
            $res['ProjectName'] = $this->projectName;
        }

        if (null !== $this->projectSpec) {
            $res['ProjectSpec'] = $this->projectSpec;
        }

        if (null !== $this->publicConnectUrl) {
            $res['PublicConnectUrl'] = $this->publicConnectUrl;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->securityIpList) {
            $res['SecurityIpList'] = $this->securityIpList;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->storageSize) {
            $res['StorageSize'] = $this->storageSize;
        }

        if (null !== $this->storageType) {
            $res['StorageType'] = $this->storageType;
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
        if (isset($map['AppliedIdleTimeHours'])) {
            $model->appliedIdleTimeHours = $map['AppliedIdleTimeHours'];
        }

        if (isset($map['AutoScale'])) {
            $model->autoScale = $map['AutoScale'];
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['DBSecurityIpList'])) {
            $model->DBSecurityIpList = $map['DBSecurityIpList'];
        }

        if (isset($map['DashboardPassword'])) {
            $model->dashboardPassword = $map['DashboardPassword'];
        }

        if (isset($map['DashboardUserName'])) {
            $model->dashboardUserName = $map['DashboardUserName'];
        }

        if (isset($map['DiskPerformanceLevel'])) {
            $model->diskPerformanceLevel = $map['DiskPerformanceLevel'];
        }

        if (isset($map['ElasticMaxCu'])) {
            $model->elasticMaxCu = $map['ElasticMaxCu'];
        }

        if (isset($map['ElasticMinCu'])) {
            $model->elasticMinCu = $map['ElasticMinCu'];
        }

        if (isset($map['EnableDynamicElastic'])) {
            $model->enableDynamicElastic = $map['EnableDynamicElastic'];
        }

        if (isset($map['EnableHA'])) {
            $model->enableHA = $map['EnableHA'];
        }

        if (isset($map['EnableMultiTenant'])) {
            $model->enableMultiTenant = $map['EnableMultiTenant'];
        }

        if (isset($map['Engine'])) {
            $model->engine = $map['Engine'];
        }

        if (isset($map['EngineVersion'])) {
            $model->engineVersion = $map['EngineVersion'];
        }

        if (isset($map['Eni'])) {
            $model->eni = $map['Eni'];
        }

        if (isset($map['InstanceVersion'])) {
            $model->instanceVersion = $map['InstanceVersion'];
        }

        if (isset($map['Lightweight'])) {
            $model->lightweight = $map['Lightweight'];
        }

        if (isset($map['PayType'])) {
            $model->payType = $map['PayType'];
        }

        if (isset($map['PrivateConnectUrl'])) {
            $model->privateConnectUrl = $map['PrivateConnectUrl'];
        }

        if (isset($map['ProjectDescription'])) {
            $model->projectDescription = $map['ProjectDescription'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['ProjectName'])) {
            $model->projectName = $map['ProjectName'];
        }

        if (isset($map['ProjectSpec'])) {
            $model->projectSpec = $map['ProjectSpec'];
        }

        if (isset($map['PublicConnectUrl'])) {
            $model->publicConnectUrl = $map['PublicConnectUrl'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['SecurityIpList'])) {
            $model->securityIpList = $map['SecurityIpList'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['StorageSize'])) {
            $model->storageSize = $map['StorageSize'];
        }

        if (isset($map['StorageType'])) {
            $model->storageType = $map['StorageType'];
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
