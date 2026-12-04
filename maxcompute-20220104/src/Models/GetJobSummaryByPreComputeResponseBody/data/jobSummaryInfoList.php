<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetJobSummaryByPreComputeResponseBody\data;

use AlibabaCloud\Dara\Model;

class jobSummaryInfoList extends Model
{
    /**
     * @var int
     */
    public $endNum;

    /**
     * @var int
     */
    public $runNum;

    /**
     * @var int
     */
    public $submittedNum;

    /**
     * @var int
     */
    public $time;

    /**
     * @var int
     */
    public $total;
    protected $_name = [
        'endNum' => 'endNum',
        'runNum' => 'runNum',
        'submittedNum' => 'submittedNum',
        'time' => 'time',
        'total' => 'total',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->endNum) {
            $res['endNum'] = $this->endNum;
        }

        if (null !== $this->runNum) {
            $res['runNum'] = $this->runNum;
        }

        if (null !== $this->submittedNum) {
            $res['submittedNum'] = $this->submittedNum;
        }

        if (null !== $this->time) {
            $res['time'] = $this->time;
        }

        if (null !== $this->total) {
            $res['total'] = $this->total;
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
        if (isset($map['endNum'])) {
            $model->endNum = $map['endNum'];
        }

        if (isset($map['runNum'])) {
            $model->runNum = $map['runNum'];
        }

        if (isset($map['submittedNum'])) {
            $model->submittedNum = $map['submittedNum'];
        }

        if (isset($map['time'])) {
            $model->time = $map['time'];
        }

        if (isset($map['total'])) {
            $model->total = $map['total'];
        }

        return $model;
    }
}
