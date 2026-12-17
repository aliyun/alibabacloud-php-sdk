<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aiad\V20261022\Models\ListAiGenerationWithSuperResolutionJobResponseBody\jobs;

use AlibabaCloud\Dara\Model;

class jobParams extends Model
{
    /**
     * @var bool
     */
    public $enableAudio;

    /**
     * @var bool
     */
    public $promptExtend;

    /**
     * @var int
     */
    public $seed;

    /**
     * @var bool
     */
    public $watermark;
    protected $_name = [
        'enableAudio' => 'EnableAudio',
        'promptExtend' => 'PromptExtend',
        'seed' => 'Seed',
        'watermark' => 'Watermark',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->enableAudio) {
            $res['EnableAudio'] = $this->enableAudio;
        }

        if (null !== $this->promptExtend) {
            $res['PromptExtend'] = $this->promptExtend;
        }

        if (null !== $this->seed) {
            $res['Seed'] = $this->seed;
        }

        if (null !== $this->watermark) {
            $res['Watermark'] = $this->watermark;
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
        if (isset($map['EnableAudio'])) {
            $model->enableAudio = $map['EnableAudio'];
        }

        if (isset($map['PromptExtend'])) {
            $model->promptExtend = $map['PromptExtend'];
        }

        if (isset($map['Seed'])) {
            $model->seed = $map['Seed'];
        }

        if (isset($map['Watermark'])) {
            $model->watermark = $map['Watermark'];
        }

        return $model;
    }
}
