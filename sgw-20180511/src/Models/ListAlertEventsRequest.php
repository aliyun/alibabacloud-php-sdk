<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models;

use AlibabaCloud\Dara\Model;

class ListAlertEventsRequest extends Model
{
    /**
     * @var int
     */
    public $firstTriggerTimestampEndTime;

    /**
     * @var int
     */
    public $firstTriggerTimestampStartTime;

    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var string
     */
    public $gatewayRegionId;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $securityToken;

    /**
     * @var string
     */
    public $shareIndexId;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'firstTriggerTimestampEndTime' => 'FirstTriggerTimestampEndTime',
        'firstTriggerTimestampStartTime' => 'FirstTriggerTimestampStartTime',
        'gatewayId' => 'GatewayId',
        'gatewayRegionId' => 'GatewayRegionId',
        'pageNumber' => 'PageNumber',
        'pageSize' => 'PageSize',
        'securityToken' => 'SecurityToken',
        'shareIndexId' => 'ShareIndexId',
        'status' => 'Status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->firstTriggerTimestampEndTime) {
            $res['FirstTriggerTimestampEndTime'] = $this->firstTriggerTimestampEndTime;
        }

        if (null !== $this->firstTriggerTimestampStartTime) {
            $res['FirstTriggerTimestampStartTime'] = $this->firstTriggerTimestampStartTime;
        }

        if (null !== $this->gatewayId) {
            $res['GatewayId'] = $this->gatewayId;
        }

        if (null !== $this->gatewayRegionId) {
            $res['GatewayRegionId'] = $this->gatewayRegionId;
        }

        if (null !== $this->pageNumber) {
            $res['PageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->securityToken) {
            $res['SecurityToken'] = $this->securityToken;
        }

        if (null !== $this->shareIndexId) {
            $res['ShareIndexId'] = $this->shareIndexId;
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
        if (isset($map['FirstTriggerTimestampEndTime'])) {
            $model->firstTriggerTimestampEndTime = $map['FirstTriggerTimestampEndTime'];
        }

        if (isset($map['FirstTriggerTimestampStartTime'])) {
            $model->firstTriggerTimestampStartTime = $map['FirstTriggerTimestampStartTime'];
        }

        if (isset($map['GatewayId'])) {
            $model->gatewayId = $map['GatewayId'];
        }

        if (isset($map['GatewayRegionId'])) {
            $model->gatewayRegionId = $map['GatewayRegionId'];
        }

        if (isset($map['PageNumber'])) {
            $model->pageNumber = $map['PageNumber'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['SecurityToken'])) {
            $model->securityToken = $map['SecurityToken'];
        }

        if (isset($map['ShareIndexId'])) {
            $model->shareIndexId = $map['ShareIndexId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
