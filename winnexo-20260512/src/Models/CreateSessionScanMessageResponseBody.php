<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;

class CreateSessionScanMessageResponseBody extends Model
{
    /**
     * @var string
     */
    public $assistantMessageId;

    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $generationId;

    /**
     * @var string
     */
    public $generationStatus;

    /**
     * @var string
     */
    public $message;

    /**
     * @var string
     */
    public $phase;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $submitStatus;

    /**
     * @var string
     */
    public $taskKey;
    protected $_name = [
        'assistantMessageId' => 'assistantMessageId',
        'code' => 'code',
        'generationId' => 'generationId',
        'generationStatus' => 'generationStatus',
        'message' => 'message',
        'phase' => 'phase',
        'requestId' => 'requestId',
        'submitStatus' => 'submitStatus',
        'taskKey' => 'taskKey',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assistantMessageId) {
            $res['assistantMessageId'] = $this->assistantMessageId;
        }

        if (null !== $this->code) {
            $res['code'] = $this->code;
        }

        if (null !== $this->generationId) {
            $res['generationId'] = $this->generationId;
        }

        if (null !== $this->generationStatus) {
            $res['generationStatus'] = $this->generationStatus;
        }

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->phase) {
            $res['phase'] = $this->phase;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->submitStatus) {
            $res['submitStatus'] = $this->submitStatus;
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
        if (isset($map['assistantMessageId'])) {
            $model->assistantMessageId = $map['assistantMessageId'];
        }

        if (isset($map['code'])) {
            $model->code = $map['code'];
        }

        if (isset($map['generationId'])) {
            $model->generationId = $map['generationId'];
        }

        if (isset($map['generationStatus'])) {
            $model->generationStatus = $map['generationStatus'];
        }

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['phase'])) {
            $model->phase = $map['phase'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['submitStatus'])) {
            $model->submitStatus = $map['submitStatus'];
        }

        if (isset($map['taskKey'])) {
            $model->taskKey = $map['taskKey'];
        }

        return $model;
    }
}
