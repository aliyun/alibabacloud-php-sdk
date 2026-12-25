<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewayResponseBody\elasticNodes;

class DescribeGatewayResponseBody extends Model
{
    /**
     * @var int
     */
    public $activatedTime;

    /**
     * @var string
     */
    public $buyURL;

    /**
     * @var int
     */
    public $capacity;

    /**
     * @var string
     */
    public $category;

    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $commonBuyInstanceId;

    /**
     * @var int
     */
    public $createdTime;

    /**
     * @var int
     */
    public $dataLoadInterval;

    /**
     * @var string
     */
    public $dataLoadType;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $ecsInstanceId;

    /**
     * @var bool
     */
    public $elasticGateway;

    /**
     * @var elasticNodes
     */
    public $elasticNodes;

    /**
     * @var int
     */
    public $expireStatus;

    /**
     * @var int
     */
    public $expiredTime;

    /**
     * @var string
     */
    public $gatewayClass;

    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var string
     */
    public $gatewayRegionId;

    /**
     * @var string
     */
    public $gatewayType;

    /**
     * @var string
     */
    public $gatewayVersion;

    /**
     * @var bool
     */
    public $highAvailability;

    /**
     * @var string
     */
    public $innerIp;

    /**
     * @var string
     */
    public $innerIpv6Ip;

    /**
     * @var string
     */
    public $ip;

    /**
     * @var bool
     */
    public $isPostPaid;

    /**
     * @var bool
     */
    public $isReleaseAfterExpiration;

    /**
     * @var string
     */
    public $lastErrorKey;

    /**
     * @var string
     */
    public $location;

    /**
     * @var int
     */
    public $maxThroughput;

    /**
     * @var string
     */
    public $message;

    /**
     * @var string
     */
    public $name;

    /**
     * @var int
     */
    public $publicNetworkBandwidth;

    /**
     * @var string
     */
    public $renewURL;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $secondaryVSwitchId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $storageBundleId;

    /**
     * @var bool
     */
    public $success;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var string
     */
    public $type;

    /**
     * @var string
     */
    public $untrustedEnvInstanceType;

    /**
     * @var string
     */
    public $untrustedEnvOssEndpoint;

    /**
     * @var string
     */
    public $vSwitchId;

    /**
     * @var string
     */
    public $vpcId;
    protected $_name = [
        'activatedTime' => 'ActivatedTime',
        'buyURL' => 'BuyURL',
        'capacity' => 'Capacity',
        'category' => 'Category',
        'code' => 'Code',
        'commonBuyInstanceId' => 'CommonBuyInstanceId',
        'createdTime' => 'CreatedTime',
        'dataLoadInterval' => 'DataLoadInterval',
        'dataLoadType' => 'DataLoadType',
        'description' => 'Description',
        'ecsInstanceId' => 'EcsInstanceId',
        'elasticGateway' => 'ElasticGateway',
        'elasticNodes' => 'ElasticNodes',
        'expireStatus' => 'ExpireStatus',
        'expiredTime' => 'ExpiredTime',
        'gatewayClass' => 'GatewayClass',
        'gatewayId' => 'GatewayId',
        'gatewayRegionId' => 'GatewayRegionId',
        'gatewayType' => 'GatewayType',
        'gatewayVersion' => 'GatewayVersion',
        'highAvailability' => 'HighAvailability',
        'innerIp' => 'InnerIp',
        'innerIpv6Ip' => 'InnerIpv6Ip',
        'ip' => 'Ip',
        'isPostPaid' => 'IsPostPaid',
        'isReleaseAfterExpiration' => 'IsReleaseAfterExpiration',
        'lastErrorKey' => 'LastErrorKey',
        'location' => 'Location',
        'maxThroughput' => 'MaxThroughput',
        'message' => 'Message',
        'name' => 'Name',
        'publicNetworkBandwidth' => 'PublicNetworkBandwidth',
        'renewURL' => 'RenewURL',
        'requestId' => 'RequestId',
        'secondaryVSwitchId' => 'SecondaryVSwitchId',
        'status' => 'Status',
        'storageBundleId' => 'StorageBundleId',
        'success' => 'Success',
        'taskId' => 'TaskId',
        'type' => 'Type',
        'untrustedEnvInstanceType' => 'UntrustedEnvInstanceType',
        'untrustedEnvOssEndpoint' => 'UntrustedEnvOssEndpoint',
        'vSwitchId' => 'VSwitchId',
        'vpcId' => 'VpcId',
    ];

    public function validate()
    {
        if (null !== $this->elasticNodes) {
            $this->elasticNodes->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->activatedTime) {
            $res['ActivatedTime'] = $this->activatedTime;
        }

        if (null !== $this->buyURL) {
            $res['BuyURL'] = $this->buyURL;
        }

        if (null !== $this->capacity) {
            $res['Capacity'] = $this->capacity;
        }

        if (null !== $this->category) {
            $res['Category'] = $this->category;
        }

        if (null !== $this->code) {
            $res['Code'] = $this->code;
        }

        if (null !== $this->commonBuyInstanceId) {
            $res['CommonBuyInstanceId'] = $this->commonBuyInstanceId;
        }

        if (null !== $this->createdTime) {
            $res['CreatedTime'] = $this->createdTime;
        }

        if (null !== $this->dataLoadInterval) {
            $res['DataLoadInterval'] = $this->dataLoadInterval;
        }

        if (null !== $this->dataLoadType) {
            $res['DataLoadType'] = $this->dataLoadType;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->ecsInstanceId) {
            $res['EcsInstanceId'] = $this->ecsInstanceId;
        }

        if (null !== $this->elasticGateway) {
            $res['ElasticGateway'] = $this->elasticGateway;
        }

        if (null !== $this->elasticNodes) {
            $res['ElasticNodes'] = null !== $this->elasticNodes ? $this->elasticNodes->toArray($noStream) : $this->elasticNodes;
        }

        if (null !== $this->expireStatus) {
            $res['ExpireStatus'] = $this->expireStatus;
        }

        if (null !== $this->expiredTime) {
            $res['ExpiredTime'] = $this->expiredTime;
        }

        if (null !== $this->gatewayClass) {
            $res['GatewayClass'] = $this->gatewayClass;
        }

        if (null !== $this->gatewayId) {
            $res['GatewayId'] = $this->gatewayId;
        }

        if (null !== $this->gatewayRegionId) {
            $res['GatewayRegionId'] = $this->gatewayRegionId;
        }

        if (null !== $this->gatewayType) {
            $res['GatewayType'] = $this->gatewayType;
        }

        if (null !== $this->gatewayVersion) {
            $res['GatewayVersion'] = $this->gatewayVersion;
        }

        if (null !== $this->highAvailability) {
            $res['HighAvailability'] = $this->highAvailability;
        }

        if (null !== $this->innerIp) {
            $res['InnerIp'] = $this->innerIp;
        }

        if (null !== $this->innerIpv6Ip) {
            $res['InnerIpv6Ip'] = $this->innerIpv6Ip;
        }

        if (null !== $this->ip) {
            $res['Ip'] = $this->ip;
        }

        if (null !== $this->isPostPaid) {
            $res['IsPostPaid'] = $this->isPostPaid;
        }

        if (null !== $this->isReleaseAfterExpiration) {
            $res['IsReleaseAfterExpiration'] = $this->isReleaseAfterExpiration;
        }

        if (null !== $this->lastErrorKey) {
            $res['LastErrorKey'] = $this->lastErrorKey;
        }

        if (null !== $this->location) {
            $res['Location'] = $this->location;
        }

        if (null !== $this->maxThroughput) {
            $res['MaxThroughput'] = $this->maxThroughput;
        }

        if (null !== $this->message) {
            $res['Message'] = $this->message;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->publicNetworkBandwidth) {
            $res['PublicNetworkBandwidth'] = $this->publicNetworkBandwidth;
        }

        if (null !== $this->renewURL) {
            $res['RenewURL'] = $this->renewURL;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->secondaryVSwitchId) {
            $res['SecondaryVSwitchId'] = $this->secondaryVSwitchId;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->storageBundleId) {
            $res['StorageBundleId'] = $this->storageBundleId;
        }

        if (null !== $this->success) {
            $res['Success'] = $this->success;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
        }

        if (null !== $this->untrustedEnvInstanceType) {
            $res['UntrustedEnvInstanceType'] = $this->untrustedEnvInstanceType;
        }

        if (null !== $this->untrustedEnvOssEndpoint) {
            $res['UntrustedEnvOssEndpoint'] = $this->untrustedEnvOssEndpoint;
        }

        if (null !== $this->vSwitchId) {
            $res['VSwitchId'] = $this->vSwitchId;
        }

        if (null !== $this->vpcId) {
            $res['VpcId'] = $this->vpcId;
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
        if (isset($map['ActivatedTime'])) {
            $model->activatedTime = $map['ActivatedTime'];
        }

        if (isset($map['BuyURL'])) {
            $model->buyURL = $map['BuyURL'];
        }

        if (isset($map['Capacity'])) {
            $model->capacity = $map['Capacity'];
        }

        if (isset($map['Category'])) {
            $model->category = $map['Category'];
        }

        if (isset($map['Code'])) {
            $model->code = $map['Code'];
        }

        if (isset($map['CommonBuyInstanceId'])) {
            $model->commonBuyInstanceId = $map['CommonBuyInstanceId'];
        }

        if (isset($map['CreatedTime'])) {
            $model->createdTime = $map['CreatedTime'];
        }

        if (isset($map['DataLoadInterval'])) {
            $model->dataLoadInterval = $map['DataLoadInterval'];
        }

        if (isset($map['DataLoadType'])) {
            $model->dataLoadType = $map['DataLoadType'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['EcsInstanceId'])) {
            $model->ecsInstanceId = $map['EcsInstanceId'];
        }

        if (isset($map['ElasticGateway'])) {
            $model->elasticGateway = $map['ElasticGateway'];
        }

        if (isset($map['ElasticNodes'])) {
            $model->elasticNodes = elasticNodes::fromMap($map['ElasticNodes']);
        }

        if (isset($map['ExpireStatus'])) {
            $model->expireStatus = $map['ExpireStatus'];
        }

        if (isset($map['ExpiredTime'])) {
            $model->expiredTime = $map['ExpiredTime'];
        }

        if (isset($map['GatewayClass'])) {
            $model->gatewayClass = $map['GatewayClass'];
        }

        if (isset($map['GatewayId'])) {
            $model->gatewayId = $map['GatewayId'];
        }

        if (isset($map['GatewayRegionId'])) {
            $model->gatewayRegionId = $map['GatewayRegionId'];
        }

        if (isset($map['GatewayType'])) {
            $model->gatewayType = $map['GatewayType'];
        }

        if (isset($map['GatewayVersion'])) {
            $model->gatewayVersion = $map['GatewayVersion'];
        }

        if (isset($map['HighAvailability'])) {
            $model->highAvailability = $map['HighAvailability'];
        }

        if (isset($map['InnerIp'])) {
            $model->innerIp = $map['InnerIp'];
        }

        if (isset($map['InnerIpv6Ip'])) {
            $model->innerIpv6Ip = $map['InnerIpv6Ip'];
        }

        if (isset($map['Ip'])) {
            $model->ip = $map['Ip'];
        }

        if (isset($map['IsPostPaid'])) {
            $model->isPostPaid = $map['IsPostPaid'];
        }

        if (isset($map['IsReleaseAfterExpiration'])) {
            $model->isReleaseAfterExpiration = $map['IsReleaseAfterExpiration'];
        }

        if (isset($map['LastErrorKey'])) {
            $model->lastErrorKey = $map['LastErrorKey'];
        }

        if (isset($map['Location'])) {
            $model->location = $map['Location'];
        }

        if (isset($map['MaxThroughput'])) {
            $model->maxThroughput = $map['MaxThroughput'];
        }

        if (isset($map['Message'])) {
            $model->message = $map['Message'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['PublicNetworkBandwidth'])) {
            $model->publicNetworkBandwidth = $map['PublicNetworkBandwidth'];
        }

        if (isset($map['RenewURL'])) {
            $model->renewURL = $map['RenewURL'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['SecondaryVSwitchId'])) {
            $model->secondaryVSwitchId = $map['SecondaryVSwitchId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['StorageBundleId'])) {
            $model->storageBundleId = $map['StorageBundleId'];
        }

        if (isset($map['Success'])) {
            $model->success = $map['Success'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        if (isset($map['UntrustedEnvInstanceType'])) {
            $model->untrustedEnvInstanceType = $map['UntrustedEnvInstanceType'];
        }

        if (isset($map['UntrustedEnvOssEndpoint'])) {
            $model->untrustedEnvOssEndpoint = $map['UntrustedEnvOssEndpoint'];
        }

        if (isset($map['VSwitchId'])) {
            $model->vSwitchId = $map['VSwitchId'];
        }

        if (isset($map['VpcId'])) {
            $model->vpcId = $map['VpcId'];
        }

        return $model;
    }
}
