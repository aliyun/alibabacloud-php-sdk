<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\QwenCreate\V20261120\Models\CreateVideoTaskRequest;

use AlibabaCloud\Dara\Model;

class parameters extends Model
{
    /**
     * @var bool
     */
    public $aiWatermark;

    /**
     * @var bool
     */
    public $audio;

    /**
     * @var bool
     */
    public $brandWatermark;

    /**
     * @var int
     */
    public $duration;

    /**
     * @var string
     */
    public $outputFormat;

    /**
     * @var string
     */
    public $ratio;

    /**
     * @var string
     */
    public $referenceTaskType;

    /**
     * @var string
     */
    public $resolution;

    /**
     * @var bool
     */
    public $returnLastFrame;

    /**
     * @var int
     */
    public $seed;
    protected $_name = [
        'aiWatermark' => 'aiWatermark',
        'audio' => 'audio',
        'brandWatermark' => 'brandWatermark',
        'duration' => 'duration',
        'outputFormat' => 'outputFormat',
        'ratio' => 'ratio',
        'referenceTaskType' => 'referenceTaskType',
        'resolution' => 'resolution',
        'returnLastFrame' => 'returnLastFrame',
        'seed' => 'seed',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aiWatermark) {
            $res['aiWatermark'] = $this->aiWatermark;
        }

        if (null !== $this->audio) {
            $res['audio'] = $this->audio;
        }

        if (null !== $this->brandWatermark) {
            $res['brandWatermark'] = $this->brandWatermark;
        }

        if (null !== $this->duration) {
            $res['duration'] = $this->duration;
        }

        if (null !== $this->outputFormat) {
            $res['outputFormat'] = $this->outputFormat;
        }

        if (null !== $this->ratio) {
            $res['ratio'] = $this->ratio;
        }

        if (null !== $this->referenceTaskType) {
            $res['referenceTaskType'] = $this->referenceTaskType;
        }

        if (null !== $this->resolution) {
            $res['resolution'] = $this->resolution;
        }

        if (null !== $this->returnLastFrame) {
            $res['returnLastFrame'] = $this->returnLastFrame;
        }

        if (null !== $this->seed) {
            $res['seed'] = $this->seed;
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
        if (isset($map['aiWatermark'])) {
            $model->aiWatermark = $map['aiWatermark'];
        }

        if (isset($map['audio'])) {
            $model->audio = $map['audio'];
        }

        if (isset($map['brandWatermark'])) {
            $model->brandWatermark = $map['brandWatermark'];
        }

        if (isset($map['duration'])) {
            $model->duration = $map['duration'];
        }

        if (isset($map['outputFormat'])) {
            $model->outputFormat = $map['outputFormat'];
        }

        if (isset($map['ratio'])) {
            $model->ratio = $map['ratio'];
        }

        if (isset($map['referenceTaskType'])) {
            $model->referenceTaskType = $map['referenceTaskType'];
        }

        if (isset($map['resolution'])) {
            $model->resolution = $map['resolution'];
        }

        if (isset($map['returnLastFrame'])) {
            $model->returnLastFrame = $map['returnLastFrame'];
        }

        if (isset($map['seed'])) {
            $model->seed = $map['seed'];
        }

        return $model;
    }
}
