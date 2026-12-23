<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\ListSessionScanMessagesResponseBody;

use AlibabaCloud\Dara\Model;

class unacceptedGenerations extends Model
{
    /**
     * @var string
     */
    public $assistantMessageId;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string
     */
    public $failureReason;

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
    public $phase;

    /**
     * @var string
     */
    public $question;

    /**
     * @var string
     */
    public $submitStatus;
    protected $_name = [
        'assistantMessageId' => 'assistantMessageId',
        'createdAt' => 'createdAt',
        'failureReason' => 'failureReason',
        'generationId' => 'generationId',
        'generationStatus' => 'generationStatus',
        'phase' => 'phase',
        'question' => 'question',
        'submitStatus' => 'submitStatus',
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

        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->failureReason) {
            $res['failureReason'] = $this->failureReason;
        }

        if (null !== $this->generationId) {
            $res['generationId'] = $this->generationId;
        }

        if (null !== $this->generationStatus) {
            $res['generationStatus'] = $this->generationStatus;
        }

        if (null !== $this->phase) {
            $res['phase'] = $this->phase;
        }

        if (null !== $this->question) {
            $res['question'] = $this->question;
        }

        if (null !== $this->submitStatus) {
            $res['submitStatus'] = $this->submitStatus;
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

        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['failureReason'])) {
            $model->failureReason = $map['failureReason'];
        }

        if (isset($map['generationId'])) {
            $model->generationId = $map['generationId'];
        }

        if (isset($map['generationStatus'])) {
            $model->generationStatus = $map['generationStatus'];
        }

        if (isset($map['phase'])) {
            $model->phase = $map['phase'];
        }

        if (isset($map['question'])) {
            $model->question = $map['question'];
        }

        if (isset($map['submitStatus'])) {
            $model->submitStatus = $map['submitStatus'];
        }

        return $model;
    }
}
