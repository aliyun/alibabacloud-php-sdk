<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models;

use AlibabaCloud\Dara\Model;

class SubmitAIAppJobResponseBody extends Model
{
    /**
     * @var bool
     */
    public $historyPending;

    /**
     * @var string
     */
    public $jobId;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $runId;
    protected $_name = [
        'historyPending' => 'HistoryPending',
        'jobId' => 'JobId',
        'requestId' => 'RequestId',
        'runId' => 'RunId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->historyPending) {
            $res['HistoryPending'] = $this->historyPending;
        }

        if (null !== $this->jobId) {
            $res['JobId'] = $this->jobId;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->runId) {
            $res['RunId'] = $this->runId;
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
        if (isset($map['HistoryPending'])) {
            $model->historyPending = $map['HistoryPending'];
        }

        if (isset($map['JobId'])) {
            $model->jobId = $map['JobId'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['RunId'])) {
            $model->runId = $map['RunId'];
        }

        return $model;
    }
}
