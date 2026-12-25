<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class GenerateK8sAccessInfoRequest extends Model
{
    /**
     * @var string
     */
    public $aliyunYundunGatewayApiName;

    /**
     * @var string
     */
    public $aliyunYundunGatewayPopName;

    /**
     * @var string
     */
    public $aliyunYundunGatewayProjectName;

    /**
     * @var string
     */
    public $auditLogStore;

    /**
     * @var string
     */
    public $auditProject;

    /**
     * @var string
     */
    public $auditRegionId;

    /**
     * @var string
     */
    public $clusterId;

    /**
     * @var string
     */
    public $clusterName;

    /**
     * @var string
     */
    public $cpuArch;

    /**
     * @var string[]
     */
    public $deploymentProfileCodes;

    /**
     * @var int
     */
    public $expireDate;

    /**
     * @var int
     */
    public $groupId;

    /**
     * @var string
     */
    public $installPolicyVersion;

    /**
     * @var int
     */
    public $resourceDirectoryAccountId;

    /**
     * @var string
     */
    public $vendor;
    protected $_name = [
        'aliyunYundunGatewayApiName' => 'AliyunYundunGatewayApiName',
        'aliyunYundunGatewayPopName' => 'AliyunYundunGatewayPopName',
        'aliyunYundunGatewayProjectName' => 'AliyunYundunGatewayProjectName',
        'auditLogStore' => 'AuditLogStore',
        'auditProject' => 'AuditProject',
        'auditRegionId' => 'AuditRegionId',
        'clusterId' => 'ClusterId',
        'clusterName' => 'ClusterName',
        'cpuArch' => 'CpuArch',
        'deploymentProfileCodes' => 'DeploymentProfileCodes',
        'expireDate' => 'ExpireDate',
        'groupId' => 'GroupId',
        'installPolicyVersion' => 'InstallPolicyVersion',
        'resourceDirectoryAccountId' => 'ResourceDirectoryAccountId',
        'vendor' => 'Vendor',
    ];

    public function validate()
    {
        if (\is_array($this->deploymentProfileCodes)) {
            Model::validateArray($this->deploymentProfileCodes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aliyunYundunGatewayApiName) {
            $res['AliyunYundunGatewayApiName'] = $this->aliyunYundunGatewayApiName;
        }

        if (null !== $this->aliyunYundunGatewayPopName) {
            $res['AliyunYundunGatewayPopName'] = $this->aliyunYundunGatewayPopName;
        }

        if (null !== $this->aliyunYundunGatewayProjectName) {
            $res['AliyunYundunGatewayProjectName'] = $this->aliyunYundunGatewayProjectName;
        }

        if (null !== $this->auditLogStore) {
            $res['AuditLogStore'] = $this->auditLogStore;
        }

        if (null !== $this->auditProject) {
            $res['AuditProject'] = $this->auditProject;
        }

        if (null !== $this->auditRegionId) {
            $res['AuditRegionId'] = $this->auditRegionId;
        }

        if (null !== $this->clusterId) {
            $res['ClusterId'] = $this->clusterId;
        }

        if (null !== $this->clusterName) {
            $res['ClusterName'] = $this->clusterName;
        }

        if (null !== $this->cpuArch) {
            $res['CpuArch'] = $this->cpuArch;
        }

        if (null !== $this->deploymentProfileCodes) {
            if (\is_array($this->deploymentProfileCodes)) {
                $res['DeploymentProfileCodes'] = [];
                $n1 = 0;
                foreach ($this->deploymentProfileCodes as $item1) {
                    $res['DeploymentProfileCodes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->expireDate) {
            $res['ExpireDate'] = $this->expireDate;
        }

        if (null !== $this->groupId) {
            $res['GroupId'] = $this->groupId;
        }

        if (null !== $this->installPolicyVersion) {
            $res['InstallPolicyVersion'] = $this->installPolicyVersion;
        }

        if (null !== $this->resourceDirectoryAccountId) {
            $res['ResourceDirectoryAccountId'] = $this->resourceDirectoryAccountId;
        }

        if (null !== $this->vendor) {
            $res['Vendor'] = $this->vendor;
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
        if (isset($map['AliyunYundunGatewayApiName'])) {
            $model->aliyunYundunGatewayApiName = $map['AliyunYundunGatewayApiName'];
        }

        if (isset($map['AliyunYundunGatewayPopName'])) {
            $model->aliyunYundunGatewayPopName = $map['AliyunYundunGatewayPopName'];
        }

        if (isset($map['AliyunYundunGatewayProjectName'])) {
            $model->aliyunYundunGatewayProjectName = $map['AliyunYundunGatewayProjectName'];
        }

        if (isset($map['AuditLogStore'])) {
            $model->auditLogStore = $map['AuditLogStore'];
        }

        if (isset($map['AuditProject'])) {
            $model->auditProject = $map['AuditProject'];
        }

        if (isset($map['AuditRegionId'])) {
            $model->auditRegionId = $map['AuditRegionId'];
        }

        if (isset($map['ClusterId'])) {
            $model->clusterId = $map['ClusterId'];
        }

        if (isset($map['ClusterName'])) {
            $model->clusterName = $map['ClusterName'];
        }

        if (isset($map['CpuArch'])) {
            $model->cpuArch = $map['CpuArch'];
        }

        if (isset($map['DeploymentProfileCodes'])) {
            if (!empty($map['DeploymentProfileCodes'])) {
                $model->deploymentProfileCodes = [];
                $n1 = 0;
                foreach ($map['DeploymentProfileCodes'] as $item1) {
                    $model->deploymentProfileCodes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ExpireDate'])) {
            $model->expireDate = $map['ExpireDate'];
        }

        if (isset($map['GroupId'])) {
            $model->groupId = $map['GroupId'];
        }

        if (isset($map['InstallPolicyVersion'])) {
            $model->installPolicyVersion = $map['InstallPolicyVersion'];
        }

        if (isset($map['ResourceDirectoryAccountId'])) {
            $model->resourceDirectoryAccountId = $map['ResourceDirectoryAccountId'];
        }

        if (isset($map['Vendor'])) {
            $model->vendor = $map['Vendor'];
        }

        return $model;
    }
}
