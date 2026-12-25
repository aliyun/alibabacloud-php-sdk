<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsenterprise\V20181101\Models;

use AlibabaCloud\Dara\Model;

class UpdateOnlineDDLParamsRequest extends Model
{
    /**
     * @var string
     */
    public $cleanStrategy;

    /**
     * @var string
     */
    public $copyChunkMode;

    /**
     * @var string
     */
    public $copyChunkSize;

    /**
     * @var string
     */
    public $cutoverFailRetryTimes;

    /**
     * @var string
     */
    public $cutoverLockTimeSeconds;

    /**
     * @var string
     */
    public $cutoverWindowEndTime;

    /**
     * @var string
     */
    public $cutoverWindowStartTime;

    /**
     * @var string
     */
    public $jobDetailId;

    /**
     * @var int
     */
    public $tid;
    protected $_name = [
        'cleanStrategy' => 'CleanStrategy',
        'copyChunkMode' => 'CopyChunkMode',
        'copyChunkSize' => 'CopyChunkSize',
        'cutoverFailRetryTimes' => 'CutoverFailRetryTimes',
        'cutoverLockTimeSeconds' => 'CutoverLockTimeSeconds',
        'cutoverWindowEndTime' => 'CutoverWindowEndTime',
        'cutoverWindowStartTime' => 'CutoverWindowStartTime',
        'jobDetailId' => 'JobDetailId',
        'tid' => 'Tid',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cleanStrategy) {
            $res['CleanStrategy'] = $this->cleanStrategy;
        }

        if (null !== $this->copyChunkMode) {
            $res['CopyChunkMode'] = $this->copyChunkMode;
        }

        if (null !== $this->copyChunkSize) {
            $res['CopyChunkSize'] = $this->copyChunkSize;
        }

        if (null !== $this->cutoverFailRetryTimes) {
            $res['CutoverFailRetryTimes'] = $this->cutoverFailRetryTimes;
        }

        if (null !== $this->cutoverLockTimeSeconds) {
            $res['CutoverLockTimeSeconds'] = $this->cutoverLockTimeSeconds;
        }

        if (null !== $this->cutoverWindowEndTime) {
            $res['CutoverWindowEndTime'] = $this->cutoverWindowEndTime;
        }

        if (null !== $this->cutoverWindowStartTime) {
            $res['CutoverWindowStartTime'] = $this->cutoverWindowStartTime;
        }

        if (null !== $this->jobDetailId) {
            $res['JobDetailId'] = $this->jobDetailId;
        }

        if (null !== $this->tid) {
            $res['Tid'] = $this->tid;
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
        if (isset($map['CleanStrategy'])) {
            $model->cleanStrategy = $map['CleanStrategy'];
        }

        if (isset($map['CopyChunkMode'])) {
            $model->copyChunkMode = $map['CopyChunkMode'];
        }

        if (isset($map['CopyChunkSize'])) {
            $model->copyChunkSize = $map['CopyChunkSize'];
        }

        if (isset($map['CutoverFailRetryTimes'])) {
            $model->cutoverFailRetryTimes = $map['CutoverFailRetryTimes'];
        }

        if (isset($map['CutoverLockTimeSeconds'])) {
            $model->cutoverLockTimeSeconds = $map['CutoverLockTimeSeconds'];
        }

        if (isset($map['CutoverWindowEndTime'])) {
            $model->cutoverWindowEndTime = $map['CutoverWindowEndTime'];
        }

        if (isset($map['CutoverWindowStartTime'])) {
            $model->cutoverWindowStartTime = $map['CutoverWindowStartTime'];
        }

        if (isset($map['JobDetailId'])) {
            $model->jobDetailId = $map['JobDetailId'];
        }

        if (isset($map['Tid'])) {
            $model->tid = $map['Tid'];
        }

        return $model;
    }
}
