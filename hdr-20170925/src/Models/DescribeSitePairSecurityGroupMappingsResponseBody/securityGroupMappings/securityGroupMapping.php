<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeSitePairSecurityGroupMappingsResponseBody\securityGroupMappings;

use AlibabaCloud\Dara\Model;

class securityGroupMapping extends Model
{
    /**
     * @var bool
     */
    public $autoSyncRule;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $errorCode;

    /**
     * @var string
     */
    public $errorParams;

    /**
     * @var string
     */
    public $primaryInfrastructureId;

    /**
     * @var string
     */
    public $primarySecurityGroupDetail;

    /**
     * @var string
     */
    public $primarySecurityGroupId;

    /**
     * @var string
     */
    public $primarySecurityGroupName;

    /**
     * @var string
     */
    public $secondaryInfrastructureId;

    /**
     * @var string
     */
    public $secondarySecurityGroupDetail;

    /**
     * @var string
     */
    public $secondarySecurityGroupId;

    /**
     * @var string
     */
    public $secondarySecurityGroupName;

    /**
     * @var string
     */
    public $securityGroupMappingId;

    /**
     * @var string
     */
    public $sitePairId;

    /**
     * @var string
     */
    public $siteScopeType;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'autoSyncRule' => 'AutoSyncRule',
        'createTime' => 'CreateTime',
        'errorCode' => 'ErrorCode',
        'errorParams' => 'ErrorParams',
        'primaryInfrastructureId' => 'PrimaryInfrastructureId',
        'primarySecurityGroupDetail' => 'PrimarySecurityGroupDetail',
        'primarySecurityGroupId' => 'PrimarySecurityGroupId',
        'primarySecurityGroupName' => 'PrimarySecurityGroupName',
        'secondaryInfrastructureId' => 'SecondaryInfrastructureId',
        'secondarySecurityGroupDetail' => 'SecondarySecurityGroupDetail',
        'secondarySecurityGroupId' => 'SecondarySecurityGroupId',
        'secondarySecurityGroupName' => 'SecondarySecurityGroupName',
        'securityGroupMappingId' => 'SecurityGroupMappingId',
        'sitePairId' => 'SitePairId',
        'siteScopeType' => 'SiteScopeType',
        'status' => 'Status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->autoSyncRule) {
            $res['AutoSyncRule'] = $this->autoSyncRule;
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->errorCode) {
            $res['ErrorCode'] = $this->errorCode;
        }

        if (null !== $this->errorParams) {
            $res['ErrorParams'] = $this->errorParams;
        }

        if (null !== $this->primaryInfrastructureId) {
            $res['PrimaryInfrastructureId'] = $this->primaryInfrastructureId;
        }

        if (null !== $this->primarySecurityGroupDetail) {
            $res['PrimarySecurityGroupDetail'] = $this->primarySecurityGroupDetail;
        }

        if (null !== $this->primarySecurityGroupId) {
            $res['PrimarySecurityGroupId'] = $this->primarySecurityGroupId;
        }

        if (null !== $this->primarySecurityGroupName) {
            $res['PrimarySecurityGroupName'] = $this->primarySecurityGroupName;
        }

        if (null !== $this->secondaryInfrastructureId) {
            $res['SecondaryInfrastructureId'] = $this->secondaryInfrastructureId;
        }

        if (null !== $this->secondarySecurityGroupDetail) {
            $res['SecondarySecurityGroupDetail'] = $this->secondarySecurityGroupDetail;
        }

        if (null !== $this->secondarySecurityGroupId) {
            $res['SecondarySecurityGroupId'] = $this->secondarySecurityGroupId;
        }

        if (null !== $this->secondarySecurityGroupName) {
            $res['SecondarySecurityGroupName'] = $this->secondarySecurityGroupName;
        }

        if (null !== $this->securityGroupMappingId) {
            $res['SecurityGroupMappingId'] = $this->securityGroupMappingId;
        }

        if (null !== $this->sitePairId) {
            $res['SitePairId'] = $this->sitePairId;
        }

        if (null !== $this->siteScopeType) {
            $res['SiteScopeType'] = $this->siteScopeType;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['AutoSyncRule'])) {
            $model->autoSyncRule = $map['AutoSyncRule'];
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['ErrorCode'])) {
            $model->errorCode = $map['ErrorCode'];
        }

        if (isset($map['ErrorParams'])) {
            $model->errorParams = $map['ErrorParams'];
        }

        if (isset($map['PrimaryInfrastructureId'])) {
            $model->primaryInfrastructureId = $map['PrimaryInfrastructureId'];
        }

        if (isset($map['PrimarySecurityGroupDetail'])) {
            $model->primarySecurityGroupDetail = $map['PrimarySecurityGroupDetail'];
        }

        if (isset($map['PrimarySecurityGroupId'])) {
            $model->primarySecurityGroupId = $map['PrimarySecurityGroupId'];
        }

        if (isset($map['PrimarySecurityGroupName'])) {
            $model->primarySecurityGroupName = $map['PrimarySecurityGroupName'];
        }

        if (isset($map['SecondaryInfrastructureId'])) {
            $model->secondaryInfrastructureId = $map['SecondaryInfrastructureId'];
        }

        if (isset($map['SecondarySecurityGroupDetail'])) {
            $model->secondarySecurityGroupDetail = $map['SecondarySecurityGroupDetail'];
        }

        if (isset($map['SecondarySecurityGroupId'])) {
            $model->secondarySecurityGroupId = $map['SecondarySecurityGroupId'];
        }

        if (isset($map['SecondarySecurityGroupName'])) {
            $model->secondarySecurityGroupName = $map['SecondarySecurityGroupName'];
        }

        if (isset($map['SecurityGroupMappingId'])) {
            $model->securityGroupMappingId = $map['SecurityGroupMappingId'];
        }

        if (isset($map['SitePairId'])) {
            $model->sitePairId = $map['SitePairId'];
        }

        if (isset($map['SiteScopeType'])) {
            $model->siteScopeType = $map['SiteScopeType'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
