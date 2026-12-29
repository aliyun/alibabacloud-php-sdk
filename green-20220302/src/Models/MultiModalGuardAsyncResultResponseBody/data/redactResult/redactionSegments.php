<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Green\V20220302\Models\MultiModalGuardAsyncResultResponseBody\data\redactResult;

use AlibabaCloud\Dara\Model;

class redactionSegments extends Model
{
    /**
     * @var int
     */
    public $endFrame;

    /**
     * @var float
     */
    public $endTime;

    /**
     * @var string
     */
    public $segmentId;

    /**
     * @var int
     */
    public $startFrame;

    /**
     * @var float
     */
    public $startTime;
    protected $_name = [
        'endFrame' => 'EndFrame',
        'endTime' => 'EndTime',
        'segmentId' => 'SegmentId',
        'startFrame' => 'StartFrame',
        'startTime' => 'StartTime',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->endFrame) {
            $res['EndFrame'] = $this->endFrame;
        }

        if (null !== $this->endTime) {
            $res['EndTime'] = $this->endTime;
        }

        if (null !== $this->segmentId) {
            $res['SegmentId'] = $this->segmentId;
        }

        if (null !== $this->startFrame) {
            $res['StartFrame'] = $this->startFrame;
        }

        if (null !== $this->startTime) {
            $res['StartTime'] = $this->startTime;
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
        if (isset($map['EndFrame'])) {
            $model->endFrame = $map['EndFrame'];
        }

        if (isset($map['EndTime'])) {
            $model->endTime = $map['EndTime'];
        }

        if (isset($map['SegmentId'])) {
            $model->segmentId = $map['SegmentId'];
        }

        if (isset($map['StartFrame'])) {
            $model->startFrame = $map['StartFrame'];
        }

        if (isset($map['StartTime'])) {
            $model->startTime = $map['StartTime'];
        }

        return $model;
    }
}
