<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsdg\V20230914\Models\GetUserGatewayInstancesResponseBody;

use AlibabaCloud\Dara\Model;

class gatewayInstanceList extends Model
{
    /**
     * @var string
     */
    public $connectEndpointType;

    /**
     * @var string
     */
    public $currentDaemonVersion;

    /**
     * @var string
     */
    public $currentVersion;

    /**
     * @var string
     */
    public $endPoint;

    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var string
     */
    public $gatewayInstanceId;

    /**
     * @var string
     */
    public $gatewayInstanceStatus;

    /**
     * @var int
     */
    public $lastUpdateTime;

    /**
     * @var string
     */
    public $localIP;

    /**
     * @var string
     */
    public $message;

    /**
     * @var string
     */
    public $outputIP;

    /**
     * @var string
     */
    public $regionId;
    protected $_name = [
        'connectEndpointType' => 'ConnectEndpointType',
        'currentDaemonVersion' => 'CurrentDaemonVersion',
        'currentVersion' => 'CurrentVersion',
        'endPoint' => 'EndPoint',
        'gatewayId' => 'GatewayId',
        'gatewayInstanceId' => 'GatewayInstanceId',
        'gatewayInstanceStatus' => 'GatewayInstanceStatus',
        'lastUpdateTime' => 'LastUpdateTime',
        'localIP' => 'LocalIP',
        'message' => 'Message',
        'outputIP' => 'OutputIP',
        'regionId' => 'RegionId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->connectEndpointType) {
            $res['ConnectEndpointType'] = $this->connectEndpointType;
        }

        if (null !== $this->currentDaemonVersion) {
            $res['CurrentDaemonVersion'] = $this->currentDaemonVersion;
        }

        if (null !== $this->currentVersion) {
            $res['CurrentVersion'] = $this->currentVersion;
        }

        if (null !== $this->endPoint) {
            $res['EndPoint'] = $this->endPoint;
        }

        if (null !== $this->gatewayId) {
            $res['GatewayId'] = $this->gatewayId;
        }

        if (null !== $this->gatewayInstanceId) {
            $res['GatewayInstanceId'] = $this->gatewayInstanceId;
        }

        if (null !== $this->gatewayInstanceStatus) {
            $res['GatewayInstanceStatus'] = $this->gatewayInstanceStatus;
        }

        if (null !== $this->lastUpdateTime) {
            $res['LastUpdateTime'] = $this->lastUpdateTime;
        }

        if (null !== $this->localIP) {
            $res['LocalIP'] = $this->localIP;
        }

        if (null !== $this->message) {
            $res['Message'] = $this->message;
        }

        if (null !== $this->outputIP) {
            $res['OutputIP'] = $this->outputIP;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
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
        if (isset($map['ConnectEndpointType'])) {
            $model->connectEndpointType = $map['ConnectEndpointType'];
        }

        if (isset($map['CurrentDaemonVersion'])) {
            $model->currentDaemonVersion = $map['CurrentDaemonVersion'];
        }

        if (isset($map['CurrentVersion'])) {
            $model->currentVersion = $map['CurrentVersion'];
        }

        if (isset($map['EndPoint'])) {
            $model->endPoint = $map['EndPoint'];
        }

        if (isset($map['GatewayId'])) {
            $model->gatewayId = $map['GatewayId'];
        }

        if (isset($map['GatewayInstanceId'])) {
            $model->gatewayInstanceId = $map['GatewayInstanceId'];
        }

        if (isset($map['GatewayInstanceStatus'])) {
            $model->gatewayInstanceStatus = $map['GatewayInstanceStatus'];
        }

        if (isset($map['LastUpdateTime'])) {
            $model->lastUpdateTime = $map['LastUpdateTime'];
        }

        if (isset($map['LocalIP'])) {
            $model->localIP = $map['LocalIP'];
        }

        if (isset($map['Message'])) {
            $model->message = $map['Message'];
        }

        if (isset($map['OutputIP'])) {
            $model->outputIP = $map['OutputIP'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        return $model;
    }
}
