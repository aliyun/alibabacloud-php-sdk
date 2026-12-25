<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models\ListAlertEventsResponseBody;

use AlibabaCloud\Dara\Model;

class alertEvents extends Model
{
    /**
     * @var int
     */
    public $accountId;

    /**
     * @var bool
     */
    public $display;

    /**
     * @var int
     */
    public $firstTriggerTimestamp;

    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var string
     */
    public $gatewayStatus;

    /**
     * @var int
     */
    public $lastTriggerTimestamp;

    /**
     * @var string
     */
    public $level;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $shareIndexId;

    /**
     * @var string
     */
    public $shareStatus;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $storageBundleId;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'accountId' => 'AccountId',
        'display' => 'Display',
        'firstTriggerTimestamp' => 'FirstTriggerTimestamp',
        'gatewayId' => 'GatewayId',
        'gatewayStatus' => 'GatewayStatus',
        'lastTriggerTimestamp' => 'LastTriggerTimestamp',
        'level' => 'Level',
        'regionId' => 'RegionId',
        'shareIndexId' => 'ShareIndexId',
        'shareStatus' => 'ShareStatus',
        'status' => 'Status',
        'storageBundleId' => 'StorageBundleId',
        'type' => 'Type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accountId) {
            $res['AccountId'] = $this->accountId;
        }

        if (null !== $this->display) {
            $res['Display'] = $this->display;
        }

        if (null !== $this->firstTriggerTimestamp) {
            $res['FirstTriggerTimestamp'] = $this->firstTriggerTimestamp;
        }

        if (null !== $this->gatewayId) {
            $res['GatewayId'] = $this->gatewayId;
        }

        if (null !== $this->gatewayStatus) {
            $res['GatewayStatus'] = $this->gatewayStatus;
        }

        if (null !== $this->lastTriggerTimestamp) {
            $res['LastTriggerTimestamp'] = $this->lastTriggerTimestamp;
        }

        if (null !== $this->level) {
            $res['Level'] = $this->level;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->shareIndexId) {
            $res['ShareIndexId'] = $this->shareIndexId;
        }

        if (null !== $this->shareStatus) {
            $res['ShareStatus'] = $this->shareStatus;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->storageBundleId) {
            $res['StorageBundleId'] = $this->storageBundleId;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['AccountId'])) {
            $model->accountId = $map['AccountId'];
        }

        if (isset($map['Display'])) {
            $model->display = $map['Display'];
        }

        if (isset($map['FirstTriggerTimestamp'])) {
            $model->firstTriggerTimestamp = $map['FirstTriggerTimestamp'];
        }

        if (isset($map['GatewayId'])) {
            $model->gatewayId = $map['GatewayId'];
        }

        if (isset($map['GatewayStatus'])) {
            $model->gatewayStatus = $map['GatewayStatus'];
        }

        if (isset($map['LastTriggerTimestamp'])) {
            $model->lastTriggerTimestamp = $map['LastTriggerTimestamp'];
        }

        if (isset($map['Level'])) {
            $model->level = $map['Level'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['ShareIndexId'])) {
            $model->shareIndexId = $map['ShareIndexId'];
        }

        if (isset($map['ShareStatus'])) {
            $model->shareStatus = $map['ShareStatus'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['StorageBundleId'])) {
            $model->storageBundleId = $map['StorageBundleId'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
