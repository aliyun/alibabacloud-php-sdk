<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceConfigResponseBody\attackSurfaceConfig;

use AlibabaCloud\Dara\Model;

class postPaidInstance extends Model
{
    /**
     * @var int
     */
    public $closeTime;

    /**
     * @var string
     */
    public $commodityCode;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var int
     */
    public $openTime;

    /**
     * @var int
     */
    public $status;

    /**
     * @var int
     */
    public $totalSwitch;
    protected $_name = [
        'closeTime' => 'CloseTime',
        'commodityCode' => 'CommodityCode',
        'instanceId' => 'InstanceId',
        'openTime' => 'OpenTime',
        'status' => 'Status',
        'totalSwitch' => 'TotalSwitch',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->closeTime) {
            $res['CloseTime'] = $this->closeTime;
        }

        if (null !== $this->commodityCode) {
            $res['CommodityCode'] = $this->commodityCode;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->openTime) {
            $res['OpenTime'] = $this->openTime;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->totalSwitch) {
            $res['TotalSwitch'] = $this->totalSwitch;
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
        if (isset($map['CloseTime'])) {
            $model->closeTime = $map['CloseTime'];
        }

        if (isset($map['CommodityCode'])) {
            $model->commodityCode = $map['CommodityCode'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['OpenTime'])) {
            $model->openTime = $map['OpenTime'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TotalSwitch'])) {
            $model->totalSwitch = $map['TotalSwitch'];
        }

        return $model;
    }
}
