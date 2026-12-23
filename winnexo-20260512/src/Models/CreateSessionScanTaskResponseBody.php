<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\CreateSessionScanTaskResponseBody\execution;

class CreateSessionScanTaskResponseBody extends Model
{
    /**
     * @var string
     */
    public $blockedReason;

    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $definitionId;

    /**
     * @var execution
     */
    public $execution;

    /**
     * @var string
     */
    public $message;

    /**
     * @var string
     */
    public $nextRunAt;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var bool
     */
    public $scheduleEnabled;

    /**
     * @var int
     */
    public $version;
    protected $_name = [
        'blockedReason' => 'blockedReason',
        'code' => 'code',
        'definitionId' => 'definitionId',
        'execution' => 'execution',
        'message' => 'message',
        'nextRunAt' => 'nextRunAt',
        'requestId' => 'requestId',
        'scheduleEnabled' => 'scheduleEnabled',
        'version' => 'version',
    ];

    public function validate()
    {
        if (null !== $this->execution) {
            $this->execution->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->blockedReason) {
            $res['blockedReason'] = $this->blockedReason;
        }

        if (null !== $this->code) {
            $res['code'] = $this->code;
        }

        if (null !== $this->definitionId) {
            $res['definitionId'] = $this->definitionId;
        }

        if (null !== $this->execution) {
            $res['execution'] = null !== $this->execution ? $this->execution->toArray($noStream) : $this->execution;
        }

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->nextRunAt) {
            $res['nextRunAt'] = $this->nextRunAt;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->scheduleEnabled) {
            $res['scheduleEnabled'] = $this->scheduleEnabled;
        }

        if (null !== $this->version) {
            $res['version'] = $this->version;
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
        if (isset($map['blockedReason'])) {
            $model->blockedReason = $map['blockedReason'];
        }

        if (isset($map['code'])) {
            $model->code = $map['code'];
        }

        if (isset($map['definitionId'])) {
            $model->definitionId = $map['definitionId'];
        }

        if (isset($map['execution'])) {
            $model->execution = execution::fromMap($map['execution']);
        }

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['nextRunAt'])) {
            $model->nextRunAt = $map['nextRunAt'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['scheduleEnabled'])) {
            $model->scheduleEnabled = $map['scheduleEnabled'];
        }

        if (isset($map['version'])) {
            $model->version = $map['version'];
        }

        return $model;
    }
}
