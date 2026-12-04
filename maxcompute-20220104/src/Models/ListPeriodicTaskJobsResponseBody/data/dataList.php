<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListPeriodicTaskJobsResponseBody\data;

use AlibabaCloud\Dara\Model;

class dataList extends Model
{
    /**
     * @var int
     */
    public $endAtTime;

    /**
     * @var string
     */
    public $instId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int
     */
    public $submittedAtTime;
    protected $_name = [
        'endAtTime' => 'endAtTime',
        'instId' => 'instId',
        'status' => 'status',
        'submittedAtTime' => 'submittedAtTime',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->endAtTime) {
            $res['endAtTime'] = $this->endAtTime;
        }

        if (null !== $this->instId) {
            $res['instId'] = $this->instId;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->submittedAtTime) {
            $res['submittedAtTime'] = $this->submittedAtTime;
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
        if (isset($map['endAtTime'])) {
            $model->endAtTime = $map['endAtTime'];
        }

        if (isset($map['instId'])) {
            $model->instId = $map['instId'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['submittedAtTime'])) {
            $model->submittedAtTime = $map['submittedAtTime'];
        }

        return $model;
    }
}
