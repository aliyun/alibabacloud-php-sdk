<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OutboundBot\V20251111\Models\ListCallDetailRecordsResponseBody\data\list_;

use AlibabaCloud\Dara\Model;

class transcripts extends Model
{
    /**
     * @var string
     */
    public $answer;

    /**
     * @var int
     */
    public $beginTime;

    /**
     * @var int
     */
    public $endTime;

    /**
     * @var int
     */
    public $eventTime;

    /**
     * @var bool
     */
    public $interrupted;

    /**
     * @var string
     */
    public $role;

    /**
     * @var string
     */
    public $sessionId;

    /**
     * @var string
     */
    public $streamId;

    /**
     * @var string
     */
    public $utterance;
    protected $_name = [
        'answer' => 'Answer',
        'beginTime' => 'BeginTime',
        'endTime' => 'EndTime',
        'eventTime' => 'EventTime',
        'interrupted' => 'Interrupted',
        'role' => 'Role',
        'sessionId' => 'SessionId',
        'streamId' => 'StreamId',
        'utterance' => 'Utterance',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->answer) {
            $res['Answer'] = $this->answer;
        }

        if (null !== $this->beginTime) {
            $res['BeginTime'] = $this->beginTime;
        }

        if (null !== $this->endTime) {
            $res['EndTime'] = $this->endTime;
        }

        if (null !== $this->eventTime) {
            $res['EventTime'] = $this->eventTime;
        }

        if (null !== $this->interrupted) {
            $res['Interrupted'] = $this->interrupted;
        }

        if (null !== $this->role) {
            $res['Role'] = $this->role;
        }

        if (null !== $this->sessionId) {
            $res['SessionId'] = $this->sessionId;
        }

        if (null !== $this->streamId) {
            $res['StreamId'] = $this->streamId;
        }

        if (null !== $this->utterance) {
            $res['Utterance'] = $this->utterance;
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
        if (isset($map['Answer'])) {
            $model->answer = $map['Answer'];
        }

        if (isset($map['BeginTime'])) {
            $model->beginTime = $map['BeginTime'];
        }

        if (isset($map['EndTime'])) {
            $model->endTime = $map['EndTime'];
        }

        if (isset($map['EventTime'])) {
            $model->eventTime = $map['EventTime'];
        }

        if (isset($map['Interrupted'])) {
            $model->interrupted = $map['Interrupted'];
        }

        if (isset($map['Role'])) {
            $model->role = $map['Role'];
        }

        if (isset($map['SessionId'])) {
            $model->sessionId = $map['SessionId'];
        }

        if (isset($map['StreamId'])) {
            $model->streamId = $map['StreamId'];
        }

        if (isset($map['Utterance'])) {
            $model->utterance = $map['Utterance'];
        }

        return $model;
    }
}
