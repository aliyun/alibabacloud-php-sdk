<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\QwenCreate\V20261120\Models\GetGenerationTaskResponseBody\data;

use AlibabaCloud\Dara\Model;

class usage extends Model
{
    /**
     * @var float
     */
    public $duration;

    /**
     * @var float
     */
    public $inputVideoDuration;

    /**
     * @var float
     */
    public $outputVideoDuration;

    /**
     * @var string
     */
    public $ratio;

    /**
     * @var int
     */
    public $sr;

    /**
     * @var int
     */
    public $videoCount;
    protected $_name = [
        'duration' => 'duration',
        'inputVideoDuration' => 'inputVideoDuration',
        'outputVideoDuration' => 'outputVideoDuration',
        'ratio' => 'ratio',
        'sr' => 'sr',
        'videoCount' => 'videoCount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->duration) {
            $res['duration'] = $this->duration;
        }

        if (null !== $this->inputVideoDuration) {
            $res['inputVideoDuration'] = $this->inputVideoDuration;
        }

        if (null !== $this->outputVideoDuration) {
            $res['outputVideoDuration'] = $this->outputVideoDuration;
        }

        if (null !== $this->ratio) {
            $res['ratio'] = $this->ratio;
        }

        if (null !== $this->sr) {
            $res['sr'] = $this->sr;
        }

        if (null !== $this->videoCount) {
            $res['videoCount'] = $this->videoCount;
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
        if (isset($map['duration'])) {
            $model->duration = $map['duration'];
        }

        if (isset($map['inputVideoDuration'])) {
            $model->inputVideoDuration = $map['inputVideoDuration'];
        }

        if (isset($map['outputVideoDuration'])) {
            $model->outputVideoDuration = $map['outputVideoDuration'];
        }

        if (isset($map['ratio'])) {
            $model->ratio = $map['ratio'];
        }

        if (isset($map['sr'])) {
            $model->sr = $map['sr'];
        }

        if (isset($map['videoCount'])) {
            $model->videoCount = $map['videoCount'];
        }

        return $model;
    }
}
