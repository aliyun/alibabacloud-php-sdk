<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsdg\V20230914\Models\GetUserGatewaysResponseBody\gatewayList;

use AlibabaCloud\Dara\Model;

class gateway extends Model
{
    /**
     * @var string
     */
    public $creatorId;

    /**
     * @var string
     */
    public $dgVersion;

    /**
     * @var string
     */
    public $exceptionMsg;

    /**
     * @var string
     */
    public $gatewayDesc;

    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var string
     */
    public $gatewayName;

    /**
     * @var int
     */
    public $numOfExceptionInstance;

    /**
     * @var int
     */
    public $numOfRunningInstance;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $userId;
    protected $_name = [
        'creatorId' => 'CreatorId',
        'dgVersion' => 'DgVersion',
        'exceptionMsg' => 'ExceptionMsg',
        'gatewayDesc' => 'GatewayDesc',
        'gatewayId' => 'GatewayId',
        'gatewayName' => 'GatewayName',
        'numOfExceptionInstance' => 'NumOfExceptionInstance',
        'numOfRunningInstance' => 'NumOfRunningInstance',
        'regionId' => 'RegionId',
        'status' => 'Status',
        'userId' => 'UserId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->creatorId) {
            $res['CreatorId'] = $this->creatorId;
        }

        if (null !== $this->dgVersion) {
            $res['DgVersion'] = $this->dgVersion;
        }

        if (null !== $this->exceptionMsg) {
            $res['ExceptionMsg'] = $this->exceptionMsg;
        }

        if (null !== $this->gatewayDesc) {
            $res['GatewayDesc'] = $this->gatewayDesc;
        }

        if (null !== $this->gatewayId) {
            $res['GatewayId'] = $this->gatewayId;
        }

        if (null !== $this->gatewayName) {
            $res['GatewayName'] = $this->gatewayName;
        }

        if (null !== $this->numOfExceptionInstance) {
            $res['NumOfExceptionInstance'] = $this->numOfExceptionInstance;
        }

        if (null !== $this->numOfRunningInstance) {
            $res['NumOfRunningInstance'] = $this->numOfRunningInstance;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->userId) {
            $res['UserId'] = $this->userId;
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
        if (isset($map['CreatorId'])) {
            $model->creatorId = $map['CreatorId'];
        }

        if (isset($map['DgVersion'])) {
            $model->dgVersion = $map['DgVersion'];
        }

        if (isset($map['ExceptionMsg'])) {
            $model->exceptionMsg = $map['ExceptionMsg'];
        }

        if (isset($map['GatewayDesc'])) {
            $model->gatewayDesc = $map['GatewayDesc'];
        }

        if (isset($map['GatewayId'])) {
            $model->gatewayId = $map['GatewayId'];
        }

        if (isset($map['GatewayName'])) {
            $model->gatewayName = $map['GatewayName'];
        }

        if (isset($map['NumOfExceptionInstance'])) {
            $model->numOfExceptionInstance = $map['NumOfExceptionInstance'];
        }

        if (isset($map['NumOfRunningInstance'])) {
            $model->numOfRunningInstance = $map['NumOfRunningInstance'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['UserId'])) {
            $model->userId = $map['UserId'];
        }

        return $model;
    }
}
