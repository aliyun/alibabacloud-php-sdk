<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Adb\V20211201\Models\ListEdgeEvidenceResponseBody\data;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var string
     */
    public $confidence;

    /**
     * @var string
     */
    public $edgeType;

    /**
     * @var string
     */
    public $eventTime;

    /**
     * @var string
     */
    public $processId;

    /**
     * @var string
     */
    public $sqlOperation;

    /**
     * @var int
     */
    public $updateTime;
    protected $_name = [
        'confidence' => 'Confidence',
        'edgeType' => 'EdgeType',
        'eventTime' => 'EventTime',
        'processId' => 'ProcessId',
        'sqlOperation' => 'SqlOperation',
        'updateTime' => 'UpdateTime',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->confidence) {
            $res['Confidence'] = $this->confidence;
        }

        if (null !== $this->edgeType) {
            $res['EdgeType'] = $this->edgeType;
        }

        if (null !== $this->eventTime) {
            $res['EventTime'] = $this->eventTime;
        }

        if (null !== $this->processId) {
            $res['ProcessId'] = $this->processId;
        }

        if (null !== $this->sqlOperation) {
            $res['SqlOperation'] = $this->sqlOperation;
        }

        if (null !== $this->updateTime) {
            $res['UpdateTime'] = $this->updateTime;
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
        if (isset($map['Confidence'])) {
            $model->confidence = $map['Confidence'];
        }

        if (isset($map['EdgeType'])) {
            $model->edgeType = $map['EdgeType'];
        }

        if (isset($map['EventTime'])) {
            $model->eventTime = $map['EventTime'];
        }

        if (isset($map['ProcessId'])) {
            $model->processId = $map['ProcessId'];
        }

        if (isset($map['SqlOperation'])) {
            $model->sqlOperation = $map['SqlOperation'];
        }

        if (isset($map['UpdateTime'])) {
            $model->updateTime = $map['UpdateTime'];
        }

        return $model;
    }
}
