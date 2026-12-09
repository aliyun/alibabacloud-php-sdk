<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\DescribeGroupedContainerInstancesResponseBody;

use AlibabaCloud\Dara\Model;

class groupedContainerInstanceList extends Model
{
    /**
     * @var string[]
     */
    public $agentDeploymentProfiles;

    /**
     * @var string
     */
    public $agentInstallState;

    /**
     * @var bool
     */
    public $agentInstallSupported;

    /**
     * @var int
     */
    public $alarmCount;

    /**
     * @var string
     */
    public $appName;

    /**
     * @var string
     */
    public $auditLogStatus;

    /**
     * @var string
     */
    public $auditLogSupport;

    /**
     * @var string
     */
    public $clusterId;

    /**
     * @var string
     */
    public $clusterKind;

    /**
     * @var string
     */
    public $clusterName;

    /**
     * @var string
     */
    public $clusterProduct;

    /**
     * @var string
     */
    public $clusterType;

    /**
     * @var int
     */
    public $createTime;

    /**
     * @var string
     */
    public $custerState;

    /**
     * @var int
     */
    public $hcCount;

    /**
     * @var int
     */
    public $hostCount;

    /**
     * @var string
     */
    public $hostIp;

    /**
     * @var string
     */
    public $image;

    /**
     * @var string
     */
    public $imageDigest;

    /**
     * @var string
     */
    public $imageRepoName;

    /**
     * @var string
     */
    public $imageRepoNamespace;

    /**
     * @var string
     */
    public $imageRepoTag;

    /**
     * @var string
     */
    public $imageUuid;

    /**
     * @var string
     */
    public $installUnsupportedReason;

    /**
     * @var int
     */
    public $installedHostCount;

    /**
     * @var int
     */
    public $instanceCount;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $namespace;

    /**
     * @var int
     */
    public $nodeCount;

    /**
     * @var string
     */
    public $pod;

    /**
     * @var string
     */
    public $podIp;

    /**
     * @var string
     */
    public $providerAccountId;

    /**
     * @var string
     */
    public $providerClusterId;

    /**
     * @var int
     */
    public $providerCreatedAt;

    /**
     * @var string
     */
    public $providerRegionId;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $riskAssessmentState;

    /**
     * @var int
     */
    public $riskInstanceCount;

    /**
     * @var string
     */
    public $riskLevel;

    /**
     * @var string
     */
    public $riskStatus;

    /**
     * @var string
     */
    public $sourceType;

    /**
     * @var int
     */
    public $syncOpen;

    /**
     * @var int
     */
    public $syncStatus;

    /**
     * @var int
     */
    public $vendor;

    /**
     * @var int
     */
    public $vulCount;
    protected $_name = [
        'agentDeploymentProfiles' => 'AgentDeploymentProfiles',
        'agentInstallState' => 'AgentInstallState',
        'agentInstallSupported' => 'AgentInstallSupported',
        'alarmCount' => 'AlarmCount',
        'appName' => 'AppName',
        'auditLogStatus' => 'AuditLogStatus',
        'auditLogSupport' => 'AuditLogSupport',
        'clusterId' => 'ClusterId',
        'clusterKind' => 'ClusterKind',
        'clusterName' => 'ClusterName',
        'clusterProduct' => 'ClusterProduct',
        'clusterType' => 'ClusterType',
        'createTime' => 'CreateTime',
        'custerState' => 'CusterState',
        'hcCount' => 'HcCount',
        'hostCount' => 'HostCount',
        'hostIp' => 'HostIp',
        'image' => 'Image',
        'imageDigest' => 'ImageDigest',
        'imageRepoName' => 'ImageRepoName',
        'imageRepoNamespace' => 'ImageRepoNamespace',
        'imageRepoTag' => 'ImageRepoTag',
        'imageUuid' => 'ImageUuid',
        'installUnsupportedReason' => 'InstallUnsupportedReason',
        'installedHostCount' => 'InstalledHostCount',
        'instanceCount' => 'InstanceCount',
        'instanceId' => 'InstanceId',
        'namespace' => 'Namespace',
        'nodeCount' => 'NodeCount',
        'pod' => 'Pod',
        'podIp' => 'PodIp',
        'providerAccountId' => 'ProviderAccountId',
        'providerClusterId' => 'ProviderClusterId',
        'providerCreatedAt' => 'ProviderCreatedAt',
        'providerRegionId' => 'ProviderRegionId',
        'regionId' => 'RegionId',
        'riskAssessmentState' => 'RiskAssessmentState',
        'riskInstanceCount' => 'RiskInstanceCount',
        'riskLevel' => 'RiskLevel',
        'riskStatus' => 'RiskStatus',
        'sourceType' => 'SourceType',
        'syncOpen' => 'SyncOpen',
        'syncStatus' => 'SyncStatus',
        'vendor' => 'Vendor',
        'vulCount' => 'VulCount',
    ];

    public function validate()
    {
        if (\is_array($this->agentDeploymentProfiles)) {
            Model::validateArray($this->agentDeploymentProfiles);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentDeploymentProfiles) {
            if (\is_array($this->agentDeploymentProfiles)) {
                $res['AgentDeploymentProfiles'] = [];
                $n1 = 0;
                foreach ($this->agentDeploymentProfiles as $item1) {
                    $res['AgentDeploymentProfiles'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->agentInstallState) {
            $res['AgentInstallState'] = $this->agentInstallState;
        }

        if (null !== $this->agentInstallSupported) {
            $res['AgentInstallSupported'] = $this->agentInstallSupported;
        }

        if (null !== $this->alarmCount) {
            $res['AlarmCount'] = $this->alarmCount;
        }

        if (null !== $this->appName) {
            $res['AppName'] = $this->appName;
        }

        if (null !== $this->auditLogStatus) {
            $res['AuditLogStatus'] = $this->auditLogStatus;
        }

        if (null !== $this->auditLogSupport) {
            $res['AuditLogSupport'] = $this->auditLogSupport;
        }

        if (null !== $this->clusterId) {
            $res['ClusterId'] = $this->clusterId;
        }

        if (null !== $this->clusterKind) {
            $res['ClusterKind'] = $this->clusterKind;
        }

        if (null !== $this->clusterName) {
            $res['ClusterName'] = $this->clusterName;
        }

        if (null !== $this->clusterProduct) {
            $res['ClusterProduct'] = $this->clusterProduct;
        }

        if (null !== $this->clusterType) {
            $res['ClusterType'] = $this->clusterType;
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->custerState) {
            $res['CusterState'] = $this->custerState;
        }

        if (null !== $this->hcCount) {
            $res['HcCount'] = $this->hcCount;
        }

        if (null !== $this->hostCount) {
            $res['HostCount'] = $this->hostCount;
        }

        if (null !== $this->hostIp) {
            $res['HostIp'] = $this->hostIp;
        }

        if (null !== $this->image) {
            $res['Image'] = $this->image;
        }

        if (null !== $this->imageDigest) {
            $res['ImageDigest'] = $this->imageDigest;
        }

        if (null !== $this->imageRepoName) {
            $res['ImageRepoName'] = $this->imageRepoName;
        }

        if (null !== $this->imageRepoNamespace) {
            $res['ImageRepoNamespace'] = $this->imageRepoNamespace;
        }

        if (null !== $this->imageRepoTag) {
            $res['ImageRepoTag'] = $this->imageRepoTag;
        }

        if (null !== $this->imageUuid) {
            $res['ImageUuid'] = $this->imageUuid;
        }

        if (null !== $this->installUnsupportedReason) {
            $res['InstallUnsupportedReason'] = $this->installUnsupportedReason;
        }

        if (null !== $this->installedHostCount) {
            $res['InstalledHostCount'] = $this->installedHostCount;
        }

        if (null !== $this->instanceCount) {
            $res['InstanceCount'] = $this->instanceCount;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->namespace) {
            $res['Namespace'] = $this->namespace;
        }

        if (null !== $this->nodeCount) {
            $res['NodeCount'] = $this->nodeCount;
        }

        if (null !== $this->pod) {
            $res['Pod'] = $this->pod;
        }

        if (null !== $this->podIp) {
            $res['PodIp'] = $this->podIp;
        }

        if (null !== $this->providerAccountId) {
            $res['ProviderAccountId'] = $this->providerAccountId;
        }

        if (null !== $this->providerClusterId) {
            $res['ProviderClusterId'] = $this->providerClusterId;
        }

        if (null !== $this->providerCreatedAt) {
            $res['ProviderCreatedAt'] = $this->providerCreatedAt;
        }

        if (null !== $this->providerRegionId) {
            $res['ProviderRegionId'] = $this->providerRegionId;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->riskAssessmentState) {
            $res['RiskAssessmentState'] = $this->riskAssessmentState;
        }

        if (null !== $this->riskInstanceCount) {
            $res['RiskInstanceCount'] = $this->riskInstanceCount;
        }

        if (null !== $this->riskLevel) {
            $res['RiskLevel'] = $this->riskLevel;
        }

        if (null !== $this->riskStatus) {
            $res['RiskStatus'] = $this->riskStatus;
        }

        if (null !== $this->sourceType) {
            $res['SourceType'] = $this->sourceType;
        }

        if (null !== $this->syncOpen) {
            $res['SyncOpen'] = $this->syncOpen;
        }

        if (null !== $this->syncStatus) {
            $res['SyncStatus'] = $this->syncStatus;
        }

        if (null !== $this->vendor) {
            $res['Vendor'] = $this->vendor;
        }

        if (null !== $this->vulCount) {
            $res['VulCount'] = $this->vulCount;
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
        if (isset($map['AgentDeploymentProfiles'])) {
            if (!empty($map['AgentDeploymentProfiles'])) {
                $model->agentDeploymentProfiles = [];
                $n1 = 0;
                foreach ($map['AgentDeploymentProfiles'] as $item1) {
                    $model->agentDeploymentProfiles[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['AgentInstallState'])) {
            $model->agentInstallState = $map['AgentInstallState'];
        }

        if (isset($map['AgentInstallSupported'])) {
            $model->agentInstallSupported = $map['AgentInstallSupported'];
        }

        if (isset($map['AlarmCount'])) {
            $model->alarmCount = $map['AlarmCount'];
        }

        if (isset($map['AppName'])) {
            $model->appName = $map['AppName'];
        }

        if (isset($map['AuditLogStatus'])) {
            $model->auditLogStatus = $map['AuditLogStatus'];
        }

        if (isset($map['AuditLogSupport'])) {
            $model->auditLogSupport = $map['AuditLogSupport'];
        }

        if (isset($map['ClusterId'])) {
            $model->clusterId = $map['ClusterId'];
        }

        if (isset($map['ClusterKind'])) {
            $model->clusterKind = $map['ClusterKind'];
        }

        if (isset($map['ClusterName'])) {
            $model->clusterName = $map['ClusterName'];
        }

        if (isset($map['ClusterProduct'])) {
            $model->clusterProduct = $map['ClusterProduct'];
        }

        if (isset($map['ClusterType'])) {
            $model->clusterType = $map['ClusterType'];
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['CusterState'])) {
            $model->custerState = $map['CusterState'];
        }

        if (isset($map['HcCount'])) {
            $model->hcCount = $map['HcCount'];
        }

        if (isset($map['HostCount'])) {
            $model->hostCount = $map['HostCount'];
        }

        if (isset($map['HostIp'])) {
            $model->hostIp = $map['HostIp'];
        }

        if (isset($map['Image'])) {
            $model->image = $map['Image'];
        }

        if (isset($map['ImageDigest'])) {
            $model->imageDigest = $map['ImageDigest'];
        }

        if (isset($map['ImageRepoName'])) {
            $model->imageRepoName = $map['ImageRepoName'];
        }

        if (isset($map['ImageRepoNamespace'])) {
            $model->imageRepoNamespace = $map['ImageRepoNamespace'];
        }

        if (isset($map['ImageRepoTag'])) {
            $model->imageRepoTag = $map['ImageRepoTag'];
        }

        if (isset($map['ImageUuid'])) {
            $model->imageUuid = $map['ImageUuid'];
        }

        if (isset($map['InstallUnsupportedReason'])) {
            $model->installUnsupportedReason = $map['InstallUnsupportedReason'];
        }

        if (isset($map['InstalledHostCount'])) {
            $model->installedHostCount = $map['InstalledHostCount'];
        }

        if (isset($map['InstanceCount'])) {
            $model->instanceCount = $map['InstanceCount'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['Namespace'])) {
            $model->namespace = $map['Namespace'];
        }

        if (isset($map['NodeCount'])) {
            $model->nodeCount = $map['NodeCount'];
        }

        if (isset($map['Pod'])) {
            $model->pod = $map['Pod'];
        }

        if (isset($map['PodIp'])) {
            $model->podIp = $map['PodIp'];
        }

        if (isset($map['ProviderAccountId'])) {
            $model->providerAccountId = $map['ProviderAccountId'];
        }

        if (isset($map['ProviderClusterId'])) {
            $model->providerClusterId = $map['ProviderClusterId'];
        }

        if (isset($map['ProviderCreatedAt'])) {
            $model->providerCreatedAt = $map['ProviderCreatedAt'];
        }

        if (isset($map['ProviderRegionId'])) {
            $model->providerRegionId = $map['ProviderRegionId'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['RiskAssessmentState'])) {
            $model->riskAssessmentState = $map['RiskAssessmentState'];
        }

        if (isset($map['RiskInstanceCount'])) {
            $model->riskInstanceCount = $map['RiskInstanceCount'];
        }

        if (isset($map['RiskLevel'])) {
            $model->riskLevel = $map['RiskLevel'];
        }

        if (isset($map['RiskStatus'])) {
            $model->riskStatus = $map['RiskStatus'];
        }

        if (isset($map['SourceType'])) {
            $model->sourceType = $map['SourceType'];
        }

        if (isset($map['SyncOpen'])) {
            $model->syncOpen = $map['SyncOpen'];
        }

        if (isset($map['SyncStatus'])) {
            $model->syncStatus = $map['SyncStatus'];
        }

        if (isset($map['Vendor'])) {
            $model->vendor = $map['Vendor'];
        }

        if (isset($map['VulCount'])) {
            $model->vulCount = $map['VulCount'];
        }

        return $model;
    }
}
