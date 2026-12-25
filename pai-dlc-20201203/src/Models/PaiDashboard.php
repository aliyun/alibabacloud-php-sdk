<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Paidlc\V20201203\Models;

use AlibabaCloud\Dara\Model;

class PaiDashboard extends Model
{
    /**
     * @var string
     */
    public $creationTime;

    /**
     * @var string
     */
    public $creatorId;

    /**
     * @var string
     */
    public $dashboardId;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var bool
     */
    public $enablePublicIngest;

    /**
     * @var string
     */
    public $failureReason;

    /**
     * @var string[]
     */
    public $importAllowlist;

    /**
     * @var string
     */
    public $importFailureReason;

    /**
     * @var PaiDashboardImportMountSummary
     */
    public $importMountSummary;

    /**
     * @var PaiDashboardImportMount[]
     */
    public $importMounts;

    /**
     * @var string
     */
    public $importStatus;

    /**
     * @var string
     */
    public $modifiedTime;

    /**
     * @var string
     */
    public $nasDataSourceId;

    /**
     * @var string
     */
    public $nasPath;

    /**
     * @var string
     */
    public $nasUri;

    /**
     * @var PaiDashboardPodResources
     */
    public $podResources;

    /**
     * @var int
     */
    public $priority;

    /**
     * @var string
     */
    public $privateIp;

    /**
     * @var string
     */
    public $publicEipId;

    /**
     * @var string
     */
    public $publicGatewayId;

    /**
     * @var string
     */
    public $publicGatewayType;

    /**
     * @var string
     */
    public $publicIngestEndpoint;

    /**
     * @var int
     */
    public $publicIngestPort;

    /**
     * @var string
     */
    public $publicIngestReason;

    /**
     * @var string
     */
    public $publicIngestStatus;

    /**
     * @var string
     */
    public $publicIngestUrl;

    /**
     * @var int
     */
    public $publicPort;

    /**
     * @var string
     */
    public $quotaId;

    /**
     * @var int
     */
    public $revision;

    /**
     * @var int
     */
    public $sdkPort;

    /**
     * @var string
     */
    public $sdkServiceName;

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
    public $vSwitchId;

    /**
     * @var string
     */
    public $vpcDomainIngestUrl;

    /**
     * @var string
     */
    public $vpcId;

    /**
     * @var string
     */
    public $vpcIngestUrl;

    /**
     * @var int
     */
    public $webPort;

    /**
     * @var string
     */
    public $webUrl;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'creationTime' => 'CreationTime',
        'creatorId' => 'CreatorId',
        'dashboardId' => 'DashboardId',
        'displayName' => 'DisplayName',
        'enablePublicIngest' => 'EnablePublicIngest',
        'failureReason' => 'FailureReason',
        'importAllowlist' => 'ImportAllowlist',
        'importFailureReason' => 'ImportFailureReason',
        'importMountSummary' => 'ImportMountSummary',
        'importMounts' => 'ImportMounts',
        'importStatus' => 'ImportStatus',
        'modifiedTime' => 'ModifiedTime',
        'nasDataSourceId' => 'NasDataSourceId',
        'nasPath' => 'NasPath',
        'nasUri' => 'NasUri',
        'podResources' => 'PodResources',
        'priority' => 'Priority',
        'privateIp' => 'PrivateIp',
        'publicEipId' => 'PublicEipId',
        'publicGatewayId' => 'PublicGatewayId',
        'publicGatewayType' => 'PublicGatewayType',
        'publicIngestEndpoint' => 'PublicIngestEndpoint',
        'publicIngestPort' => 'PublicIngestPort',
        'publicIngestReason' => 'PublicIngestReason',
        'publicIngestStatus' => 'PublicIngestStatus',
        'publicIngestUrl' => 'PublicIngestUrl',
        'publicPort' => 'PublicPort',
        'quotaId' => 'QuotaId',
        'revision' => 'Revision',
        'sdkPort' => 'SdkPort',
        'sdkServiceName' => 'SdkServiceName',
        'securityGroupId' => 'SecurityGroupId',
        'status' => 'Status',
        'vSwitchId' => 'VSwitchId',
        'vpcDomainIngestUrl' => 'VpcDomainIngestUrl',
        'vpcId' => 'VpcId',
        'vpcIngestUrl' => 'VpcIngestUrl',
        'webPort' => 'WebPort',
        'webUrl' => 'WebUrl',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        if (\is_array($this->importAllowlist)) {
            Model::validateArray($this->importAllowlist);
        }
        if (null !== $this->importMountSummary) {
            $this->importMountSummary->validate();
        }
        if (\is_array($this->importMounts)) {
            Model::validateArray($this->importMounts);
        }
        if (null !== $this->podResources) {
            $this->podResources->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->creationTime) {
            $res['CreationTime'] = $this->creationTime;
        }

        if (null !== $this->creatorId) {
            $res['CreatorId'] = $this->creatorId;
        }

        if (null !== $this->dashboardId) {
            $res['DashboardId'] = $this->dashboardId;
        }

        if (null !== $this->displayName) {
            $res['DisplayName'] = $this->displayName;
        }

        if (null !== $this->enablePublicIngest) {
            $res['EnablePublicIngest'] = $this->enablePublicIngest;
        }

        if (null !== $this->failureReason) {
            $res['FailureReason'] = $this->failureReason;
        }

        if (null !== $this->importAllowlist) {
            if (\is_array($this->importAllowlist)) {
                $res['ImportAllowlist'] = [];
                $n1 = 0;
                foreach ($this->importAllowlist as $item1) {
                    $res['ImportAllowlist'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->importFailureReason) {
            $res['ImportFailureReason'] = $this->importFailureReason;
        }

        if (null !== $this->importMountSummary) {
            $res['ImportMountSummary'] = null !== $this->importMountSummary ? $this->importMountSummary->toArray($noStream) : $this->importMountSummary;
        }

        if (null !== $this->importMounts) {
            if (\is_array($this->importMounts)) {
                $res['ImportMounts'] = [];
                $n1 = 0;
                foreach ($this->importMounts as $item1) {
                    $res['ImportMounts'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->importStatus) {
            $res['ImportStatus'] = $this->importStatus;
        }

        if (null !== $this->modifiedTime) {
            $res['ModifiedTime'] = $this->modifiedTime;
        }

        if (null !== $this->nasDataSourceId) {
            $res['NasDataSourceId'] = $this->nasDataSourceId;
        }

        if (null !== $this->nasPath) {
            $res['NasPath'] = $this->nasPath;
        }

        if (null !== $this->nasUri) {
            $res['NasUri'] = $this->nasUri;
        }

        if (null !== $this->podResources) {
            $res['PodResources'] = null !== $this->podResources ? $this->podResources->toArray($noStream) : $this->podResources;
        }

        if (null !== $this->priority) {
            $res['Priority'] = $this->priority;
        }

        if (null !== $this->privateIp) {
            $res['PrivateIp'] = $this->privateIp;
        }

        if (null !== $this->publicEipId) {
            $res['PublicEipId'] = $this->publicEipId;
        }

        if (null !== $this->publicGatewayId) {
            $res['PublicGatewayId'] = $this->publicGatewayId;
        }

        if (null !== $this->publicGatewayType) {
            $res['PublicGatewayType'] = $this->publicGatewayType;
        }

        if (null !== $this->publicIngestEndpoint) {
            $res['PublicIngestEndpoint'] = $this->publicIngestEndpoint;
        }

        if (null !== $this->publicIngestPort) {
            $res['PublicIngestPort'] = $this->publicIngestPort;
        }

        if (null !== $this->publicIngestReason) {
            $res['PublicIngestReason'] = $this->publicIngestReason;
        }

        if (null !== $this->publicIngestStatus) {
            $res['PublicIngestStatus'] = $this->publicIngestStatus;
        }

        if (null !== $this->publicIngestUrl) {
            $res['PublicIngestUrl'] = $this->publicIngestUrl;
        }

        if (null !== $this->publicPort) {
            $res['PublicPort'] = $this->publicPort;
        }

        if (null !== $this->quotaId) {
            $res['QuotaId'] = $this->quotaId;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
        }

        if (null !== $this->sdkPort) {
            $res['SdkPort'] = $this->sdkPort;
        }

        if (null !== $this->sdkServiceName) {
            $res['SdkServiceName'] = $this->sdkServiceName;
        }

        if (null !== $this->securityGroupId) {
            $res['SecurityGroupId'] = $this->securityGroupId;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->vSwitchId) {
            $res['VSwitchId'] = $this->vSwitchId;
        }

        if (null !== $this->vpcDomainIngestUrl) {
            $res['VpcDomainIngestUrl'] = $this->vpcDomainIngestUrl;
        }

        if (null !== $this->vpcId) {
            $res['VpcId'] = $this->vpcId;
        }

        if (null !== $this->vpcIngestUrl) {
            $res['VpcIngestUrl'] = $this->vpcIngestUrl;
        }

        if (null !== $this->webPort) {
            $res['WebPort'] = $this->webPort;
        }

        if (null !== $this->webUrl) {
            $res['WebUrl'] = $this->webUrl;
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
        if (isset($map['CreationTime'])) {
            $model->creationTime = $map['CreationTime'];
        }

        if (isset($map['CreatorId'])) {
            $model->creatorId = $map['CreatorId'];
        }

        if (isset($map['DashboardId'])) {
            $model->dashboardId = $map['DashboardId'];
        }

        if (isset($map['DisplayName'])) {
            $model->displayName = $map['DisplayName'];
        }

        if (isset($map['EnablePublicIngest'])) {
            $model->enablePublicIngest = $map['EnablePublicIngest'];
        }

        if (isset($map['FailureReason'])) {
            $model->failureReason = $map['FailureReason'];
        }

        if (isset($map['ImportAllowlist'])) {
            if (!empty($map['ImportAllowlist'])) {
                $model->importAllowlist = [];
                $n1 = 0;
                foreach ($map['ImportAllowlist'] as $item1) {
                    $model->importAllowlist[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ImportFailureReason'])) {
            $model->importFailureReason = $map['ImportFailureReason'];
        }

        if (isset($map['ImportMountSummary'])) {
            $model->importMountSummary = PaiDashboardImportMountSummary::fromMap($map['ImportMountSummary']);
        }

        if (isset($map['ImportMounts'])) {
            if (!empty($map['ImportMounts'])) {
                $model->importMounts = [];
                $n1 = 0;
                foreach ($map['ImportMounts'] as $item1) {
                    $model->importMounts[$n1] = PaiDashboardImportMount::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ImportStatus'])) {
            $model->importStatus = $map['ImportStatus'];
        }

        if (isset($map['ModifiedTime'])) {
            $model->modifiedTime = $map['ModifiedTime'];
        }

        if (isset($map['NasDataSourceId'])) {
            $model->nasDataSourceId = $map['NasDataSourceId'];
        }

        if (isset($map['NasPath'])) {
            $model->nasPath = $map['NasPath'];
        }

        if (isset($map['NasUri'])) {
            $model->nasUri = $map['NasUri'];
        }

        if (isset($map['PodResources'])) {
            $model->podResources = PaiDashboardPodResources::fromMap($map['PodResources']);
        }

        if (isset($map['Priority'])) {
            $model->priority = $map['Priority'];
        }

        if (isset($map['PrivateIp'])) {
            $model->privateIp = $map['PrivateIp'];
        }

        if (isset($map['PublicEipId'])) {
            $model->publicEipId = $map['PublicEipId'];
        }

        if (isset($map['PublicGatewayId'])) {
            $model->publicGatewayId = $map['PublicGatewayId'];
        }

        if (isset($map['PublicGatewayType'])) {
            $model->publicGatewayType = $map['PublicGatewayType'];
        }

        if (isset($map['PublicIngestEndpoint'])) {
            $model->publicIngestEndpoint = $map['PublicIngestEndpoint'];
        }

        if (isset($map['PublicIngestPort'])) {
            $model->publicIngestPort = $map['PublicIngestPort'];
        }

        if (isset($map['PublicIngestReason'])) {
            $model->publicIngestReason = $map['PublicIngestReason'];
        }

        if (isset($map['PublicIngestStatus'])) {
            $model->publicIngestStatus = $map['PublicIngestStatus'];
        }

        if (isset($map['PublicIngestUrl'])) {
            $model->publicIngestUrl = $map['PublicIngestUrl'];
        }

        if (isset($map['PublicPort'])) {
            $model->publicPort = $map['PublicPort'];
        }

        if (isset($map['QuotaId'])) {
            $model->quotaId = $map['QuotaId'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        if (isset($map['SdkPort'])) {
            $model->sdkPort = $map['SdkPort'];
        }

        if (isset($map['SdkServiceName'])) {
            $model->sdkServiceName = $map['SdkServiceName'];
        }

        if (isset($map['SecurityGroupId'])) {
            $model->securityGroupId = $map['SecurityGroupId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['VSwitchId'])) {
            $model->vSwitchId = $map['VSwitchId'];
        }

        if (isset($map['VpcDomainIngestUrl'])) {
            $model->vpcDomainIngestUrl = $map['VpcDomainIngestUrl'];
        }

        if (isset($map['VpcId'])) {
            $model->vpcId = $map['VpcId'];
        }

        if (isset($map['VpcIngestUrl'])) {
            $model->vpcIngestUrl = $map['VpcIngestUrl'];
        }

        if (isset($map['WebPort'])) {
            $model->webPort = $map['WebPort'];
        }

        if (isset($map['WebUrl'])) {
            $model->webUrl = $map['WebUrl'];
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
