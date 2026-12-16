<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class GenerateRdGlobalOnceTaskResponseBody extends Model
{
    /**
     * @var bool
     */
    public $canCreate;

    /**
     * @var int
     */
    public $collectTime;

    /**
     * @var int
     */
    public $finishCount;

    /**
     * @var string
     */
    public $lastTask;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'canCreate' => 'CanCreate',
        'collectTime' => 'CollectTime',
        'finishCount' => 'FinishCount',
        'lastTask' => 'LastTask',
        'requestId' => 'RequestId',
        'taskId' => 'TaskId',
        'totalCount' => 'TotalCount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->canCreate) {
            $res['CanCreate'] = $this->canCreate;
        }

        if (null !== $this->collectTime) {
            $res['CollectTime'] = $this->collectTime;
        }

        if (null !== $this->finishCount) {
            $res['FinishCount'] = $this->finishCount;
        }

        if (null !== $this->lastTask) {
            $res['LastTask'] = $this->lastTask;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->totalCount) {
            $res['TotalCount'] = $this->totalCount;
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
        if (isset($map['CanCreate'])) {
            $model->canCreate = $map['CanCreate'];
        }

        if (isset($map['CollectTime'])) {
            $model->collectTime = $map['CollectTime'];
        }

        if (isset($map['FinishCount'])) {
            $model->finishCount = $map['FinishCount'];
        }

        if (isset($map['LastTask'])) {
            $model->lastTask = $map['LastTask'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['TotalCount'])) {
            $model->totalCount = $map['TotalCount'];
        }

        return $model;
    }
}
