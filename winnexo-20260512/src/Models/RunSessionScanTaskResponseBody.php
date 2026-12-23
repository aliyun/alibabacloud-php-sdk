<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;

class RunSessionScanTaskResponseBody extends Model
{
    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $definitionId;

    /**
     * @var string
     */
    public $dispatchStatus;

    /**
     * @var string
     */
    public $message;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $taskKey;
    protected $_name = [
        'code' => 'code',
        'definitionId' => 'definitionId',
        'dispatchStatus' => 'dispatchStatus',
        'message' => 'message',
        'requestId' => 'requestId',
        'status' => 'status',
        'taskKey' => 'taskKey',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->code) {
            $res['code'] = $this->code;
        }

        if (null !== $this->definitionId) {
            $res['definitionId'] = $this->definitionId;
        }

        if (null !== $this->dispatchStatus) {
            $res['dispatchStatus'] = $this->dispatchStatus;
        }

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->taskKey) {
            $res['taskKey'] = $this->taskKey;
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
        if (isset($map['code'])) {
            $model->code = $map['code'];
        }

        if (isset($map['definitionId'])) {
            $model->definitionId = $map['definitionId'];
        }

        if (isset($map['dispatchStatus'])) {
            $model->dispatchStatus = $map['dispatchStatus'];
        }

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['taskKey'])) {
            $model->taskKey = $map['taskKey'];
        }

        return $model;
    }
}
