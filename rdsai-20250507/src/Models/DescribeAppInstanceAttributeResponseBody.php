<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\RdsAi\V20250507\Models\DescribeAppInstanceAttributeResponseBody\components;
use AlibabaCloud\SDK\RdsAi\V20250507\Models\DescribeAppInstanceAttributeResponseBody\uploadKeyList;

class DescribeAppInstanceAttributeResponseBody extends Model
{
    /**
     * @var string
     */
    public $appName;

    /**
     * @var string
     */
    public $appType;

    /**
     * @var bool
     */
    public $archived;

    /**
     * @var string
     */
    public $branchName;

    /**
     * @var string
     */
    public $branchingEnabled;

    /**
     * @var components[]
     */
    public $components;

    /**
     * @var string
     */
    public $DBInstanceName;

    /**
     * @var string
     */
    public $eipId;

    /**
     * @var string
     */
    public $eipStatus;

    /**
     * @var string
     */
    public $instanceClass;

    /**
     * @var string
     */
    public $instanceLatestVersion;

    /**
     * @var string
     */
    public $instanceMinorVersion;

    /**
     * @var string
     */
    public $instanceName;

    /**
     * @var string
     */
    public $loginToken;

    /**
     * @var string
     */
    public $minorVersionDetail;

    /**
     * @var string
     */
    public $minorVersionReleaseNotes;

    /**
     * @var string
     */
    public $natCreatedBy;

    /**
     * @var string
     */
    public $natGatewayId;

    /**
     * @var string
     */
    public $natStatus;

    /**
     * @var string
     */
    public $publicConnectionString;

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
    public $retentionHours;

    /**
     * @var string
     */
    public $sqlExtendMoInstanceId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $uploadKey;

    /**
     * @var uploadKeyList[]
     */
    public $uploadKeyList;

    /**
     * @var string
     */
    public $vSwitchId;

    /**
     * @var string
     */
    public $vpcConnectionString;

    /**
     * @var string
     */
    public $zoneId;
    protected $_name = [
        'appName' => 'AppName',
        'appType' => 'AppType',
        'archived' => 'Archived',
        'branchName' => 'BranchName',
        'branchingEnabled' => 'BranchingEnabled',
        'components' => 'Components',
        'DBInstanceName' => 'DBInstanceName',
        'eipId' => 'EipId',
        'eipStatus' => 'EipStatus',
        'instanceClass' => 'InstanceClass',
        'instanceLatestVersion' => 'InstanceLatestVersion',
        'instanceMinorVersion' => 'InstanceMinorVersion',
        'instanceName' => 'InstanceName',
        'loginToken' => 'LoginToken',
        'minorVersionDetail' => 'MinorVersionDetail',
        'minorVersionReleaseNotes' => 'MinorVersionReleaseNotes',
        'natCreatedBy' => 'NatCreatedBy',
        'natGatewayId' => 'NatGatewayId',
        'natStatus' => 'NatStatus',
        'publicConnectionString' => 'PublicConnectionString',
        'regionId' => 'RegionId',
        'requestId' => 'RequestId',
        'retentionHours' => 'RetentionHours',
        'sqlExtendMoInstanceId' => 'SqlExtendMoInstanceId',
        'status' => 'Status',
        'uploadKey' => 'UploadKey',
        'uploadKeyList' => 'UploadKeyList',
        'vSwitchId' => 'VSwitchId',
        'vpcConnectionString' => 'VpcConnectionString',
        'zoneId' => 'ZoneId',
    ];

    public function validate()
    {
        if (\is_array($this->components)) {
            Model::validateArray($this->components);
        }
        if (\is_array($this->uploadKeyList)) {
            Model::validateArray($this->uploadKeyList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appName) {
            $res['AppName'] = $this->appName;
        }

        if (null !== $this->appType) {
            $res['AppType'] = $this->appType;
        }

        if (null !== $this->archived) {
            $res['Archived'] = $this->archived;
        }

        if (null !== $this->branchName) {
            $res['BranchName'] = $this->branchName;
        }

        if (null !== $this->branchingEnabled) {
            $res['BranchingEnabled'] = $this->branchingEnabled;
        }

        if (null !== $this->components) {
            if (\is_array($this->components)) {
                $res['Components'] = [];
                $n1 = 0;
                foreach ($this->components as $item1) {
                    $res['Components'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->DBInstanceName) {
            $res['DBInstanceName'] = $this->DBInstanceName;
        }

        if (null !== $this->eipId) {
            $res['EipId'] = $this->eipId;
        }

        if (null !== $this->eipStatus) {
            $res['EipStatus'] = $this->eipStatus;
        }

        if (null !== $this->instanceClass) {
            $res['InstanceClass'] = $this->instanceClass;
        }

        if (null !== $this->instanceLatestVersion) {
            $res['InstanceLatestVersion'] = $this->instanceLatestVersion;
        }

        if (null !== $this->instanceMinorVersion) {
            $res['InstanceMinorVersion'] = $this->instanceMinorVersion;
        }

        if (null !== $this->instanceName) {
            $res['InstanceName'] = $this->instanceName;
        }

        if (null !== $this->loginToken) {
            $res['LoginToken'] = $this->loginToken;
        }

        if (null !== $this->minorVersionDetail) {
            $res['MinorVersionDetail'] = $this->minorVersionDetail;
        }

        if (null !== $this->minorVersionReleaseNotes) {
            $res['MinorVersionReleaseNotes'] = $this->minorVersionReleaseNotes;
        }

        if (null !== $this->natCreatedBy) {
            $res['NatCreatedBy'] = $this->natCreatedBy;
        }

        if (null !== $this->natGatewayId) {
            $res['NatGatewayId'] = $this->natGatewayId;
        }

        if (null !== $this->natStatus) {
            $res['NatStatus'] = $this->natStatus;
        }

        if (null !== $this->publicConnectionString) {
            $res['PublicConnectionString'] = $this->publicConnectionString;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->retentionHours) {
            $res['RetentionHours'] = $this->retentionHours;
        }

        if (null !== $this->sqlExtendMoInstanceId) {
            $res['SqlExtendMoInstanceId'] = $this->sqlExtendMoInstanceId;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->uploadKey) {
            $res['UploadKey'] = $this->uploadKey;
        }

        if (null !== $this->uploadKeyList) {
            if (\is_array($this->uploadKeyList)) {
                $res['UploadKeyList'] = [];
                $n1 = 0;
                foreach ($this->uploadKeyList as $item1) {
                    $res['UploadKeyList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->vSwitchId) {
            $res['VSwitchId'] = $this->vSwitchId;
        }

        if (null !== $this->vpcConnectionString) {
            $res['VpcConnectionString'] = $this->vpcConnectionString;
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
        if (isset($map['AppName'])) {
            $model->appName = $map['AppName'];
        }

        if (isset($map['AppType'])) {
            $model->appType = $map['AppType'];
        }

        if (isset($map['Archived'])) {
            $model->archived = $map['Archived'];
        }

        if (isset($map['BranchName'])) {
            $model->branchName = $map['BranchName'];
        }

        if (isset($map['BranchingEnabled'])) {
            $model->branchingEnabled = $map['BranchingEnabled'];
        }

        if (isset($map['Components'])) {
            if (!empty($map['Components'])) {
                $model->components = [];
                $n1 = 0;
                foreach ($map['Components'] as $item1) {
                    $model->components[$n1] = components::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['DBInstanceName'])) {
            $model->DBInstanceName = $map['DBInstanceName'];
        }

        if (isset($map['EipId'])) {
            $model->eipId = $map['EipId'];
        }

        if (isset($map['EipStatus'])) {
            $model->eipStatus = $map['EipStatus'];
        }

        if (isset($map['InstanceClass'])) {
            $model->instanceClass = $map['InstanceClass'];
        }

        if (isset($map['InstanceLatestVersion'])) {
            $model->instanceLatestVersion = $map['InstanceLatestVersion'];
        }

        if (isset($map['InstanceMinorVersion'])) {
            $model->instanceMinorVersion = $map['InstanceMinorVersion'];
        }

        if (isset($map['InstanceName'])) {
            $model->instanceName = $map['InstanceName'];
        }

        if (isset($map['LoginToken'])) {
            $model->loginToken = $map['LoginToken'];
        }

        if (isset($map['MinorVersionDetail'])) {
            $model->minorVersionDetail = $map['MinorVersionDetail'];
        }

        if (isset($map['MinorVersionReleaseNotes'])) {
            $model->minorVersionReleaseNotes = $map['MinorVersionReleaseNotes'];
        }

        if (isset($map['NatCreatedBy'])) {
            $model->natCreatedBy = $map['NatCreatedBy'];
        }

        if (isset($map['NatGatewayId'])) {
            $model->natGatewayId = $map['NatGatewayId'];
        }

        if (isset($map['NatStatus'])) {
            $model->natStatus = $map['NatStatus'];
        }

        if (isset($map['PublicConnectionString'])) {
            $model->publicConnectionString = $map['PublicConnectionString'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['RetentionHours'])) {
            $model->retentionHours = $map['RetentionHours'];
        }

        if (isset($map['SqlExtendMoInstanceId'])) {
            $model->sqlExtendMoInstanceId = $map['SqlExtendMoInstanceId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['UploadKey'])) {
            $model->uploadKey = $map['UploadKey'];
        }

        if (isset($map['UploadKeyList'])) {
            if (!empty($map['UploadKeyList'])) {
                $model->uploadKeyList = [];
                $n1 = 0;
                foreach ($map['UploadKeyList'] as $item1) {
                    $model->uploadKeyList[$n1] = uploadKeyList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['VSwitchId'])) {
            $model->vSwitchId = $map['VSwitchId'];
        }

        if (isset($map['VpcConnectionString'])) {
            $model->vpcConnectionString = $map['VpcConnectionString'];
        }

        if (isset($map['ZoneId'])) {
            $model->zoneId = $map['ZoneId'];
        }

        return $model;
    }
}
