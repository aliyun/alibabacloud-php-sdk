<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class GetMetricRequest extends Model
{
    /**
     * @var int
     */
    public $endTime;

    /**
     * @var int
     */
    public $period;

    /**
     * @var string
     */
    public $region;

    /**
     * @var string
     */
    public $selectInfo;

    /**
     * @var int
     */
    public $startTime;

    /**
     * @var string
     */
    public $tenantId;
    protected $_name = [
        'endTime' => 'endTime',
        'period' => 'period',
        'region' => 'region',
        'selectInfo' => 'selectInfo',
        'startTime' => 'startTime',
        'tenantId' => 'tenantId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->endTime) {
            $res['endTime'] = $this->endTime;
        }

        if (null !== $this->period) {
            $res['period'] = $this->period;
        }

        if (null !== $this->region) {
            $res['region'] = $this->region;
        }

        if (null !== $this->selectInfo) {
            $res['selectInfo'] = $this->selectInfo;
        }

        if (null !== $this->startTime) {
            $res['startTime'] = $this->startTime;
        }

        if (null !== $this->tenantId) {
            $res['tenantId'] = $this->tenantId;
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
        if (isset($map['endTime'])) {
            $model->endTime = $map['endTime'];
        }

        if (isset($map['period'])) {
            $model->period = $map['period'];
        }

        if (isset($map['region'])) {
            $model->region = $map['region'];
        }

        if (isset($map['selectInfo'])) {
            $model->selectInfo = $map['selectInfo'];
        }

        if (isset($map['startTime'])) {
            $model->startTime = $map['startTime'];
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        return $model;
    }
}
