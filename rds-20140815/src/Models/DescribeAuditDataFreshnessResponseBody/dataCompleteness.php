<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models\DescribeAuditDataFreshnessResponseBody;

use AlibabaCloud\Dara\Model;

class dataCompleteness extends Model
{
    /**
     * @var string
     */
    public $completeThrough;

    /**
     * @var int
     */
    public $ingestionLagSeconds;

    /**
     * @var string
     */
    public $latestEventTime;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'completeThrough' => 'CompleteThrough',
        'ingestionLagSeconds' => 'IngestionLagSeconds',
        'latestEventTime' => 'LatestEventTime',
        'status' => 'Status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->completeThrough) {
            $res['CompleteThrough'] = $this->completeThrough;
        }

        if (null !== $this->ingestionLagSeconds) {
            $res['IngestionLagSeconds'] = $this->ingestionLagSeconds;
        }

        if (null !== $this->latestEventTime) {
            $res['LatestEventTime'] = $this->latestEventTime;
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
        if (isset($map['CompleteThrough'])) {
            $model->completeThrough = $map['CompleteThrough'];
        }

        if (isset($map['IngestionLagSeconds'])) {
            $model->ingestionLagSeconds = $map['IngestionLagSeconds'];
        }

        if (isset($map['LatestEventTime'])) {
            $model->latestEventTime = $map['LatestEventTime'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
