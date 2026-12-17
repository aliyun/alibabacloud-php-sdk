<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aiad\V20261022\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Aiad\V20261022\Models\SubmitAiGenerationWithSuperResolutionJobRequest\inputAssets;
use AlibabaCloud\SDK\Aiad\V20261022\Models\SubmitAiGenerationWithSuperResolutionJobRequest\jobParams;
use AlibabaCloud\SDK\Aiad\V20261022\Models\SubmitAiGenerationWithSuperResolutionJobRequest\superResolution;

class SubmitAiGenerationWithSuperResolutionJobRequest extends Model
{
    /**
     * @var string
     */
    public $aspectRatio;

    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var int
     */
    public $duration;

    /**
     * @var inputAssets[]
     */
    public $inputAssets;

    /**
     * @var jobParams
     */
    public $jobParams;

    /**
     * @var string
     */
    public $jobType;

    /**
     * @var string
     */
    public $model;

    /**
     * @var string
     */
    public $prompt;

    /**
     * @var string
     */
    public $resolution;

    /**
     * @var superResolution
     */
    public $superResolution;
    protected $_name = [
        'aspectRatio' => 'AspectRatio',
        'clientToken' => 'ClientToken',
        'duration' => 'Duration',
        'inputAssets' => 'InputAssets',
        'jobParams' => 'JobParams',
        'jobType' => 'JobType',
        'model' => 'Model',
        'prompt' => 'Prompt',
        'resolution' => 'Resolution',
        'superResolution' => 'SuperResolution',
    ];

    public function validate()
    {
        if (\is_array($this->inputAssets)) {
            Model::validateArray($this->inputAssets);
        }
        if (null !== $this->jobParams) {
            $this->jobParams->validate();
        }
        if (null !== $this->superResolution) {
            $this->superResolution->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aspectRatio) {
            $res['AspectRatio'] = $this->aspectRatio;
        }

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->duration) {
            $res['Duration'] = $this->duration;
        }

        if (null !== $this->inputAssets) {
            if (\is_array($this->inputAssets)) {
                $res['InputAssets'] = [];
                $n1 = 0;
                foreach ($this->inputAssets as $item1) {
                    $res['InputAssets'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->jobParams) {
            $res['JobParams'] = null !== $this->jobParams ? $this->jobParams->toArray($noStream) : $this->jobParams;
        }

        if (null !== $this->jobType) {
            $res['JobType'] = $this->jobType;
        }

        if (null !== $this->model) {
            $res['Model'] = $this->model;
        }

        if (null !== $this->prompt) {
            $res['Prompt'] = $this->prompt;
        }

        if (null !== $this->resolution) {
            $res['Resolution'] = $this->resolution;
        }

        if (null !== $this->superResolution) {
            $res['SuperResolution'] = null !== $this->superResolution ? $this->superResolution->toArray($noStream) : $this->superResolution;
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
        if (isset($map['AspectRatio'])) {
            $model->aspectRatio = $map['AspectRatio'];
        }

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['Duration'])) {
            $model->duration = $map['Duration'];
        }

        if (isset($map['InputAssets'])) {
            if (!empty($map['InputAssets'])) {
                $model->inputAssets = [];
                $n1 = 0;
                foreach ($map['InputAssets'] as $item1) {
                    $model->inputAssets[$n1] = inputAssets::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['JobParams'])) {
            $model->jobParams = jobParams::fromMap($map['JobParams']);
        }

        if (isset($map['JobType'])) {
            $model->jobType = $map['JobType'];
        }

        if (isset($map['Model'])) {
            $model->model = $map['Model'];
        }

        if (isset($map['Prompt'])) {
            $model->prompt = $map['Prompt'];
        }

        if (isset($map['Resolution'])) {
            $model->resolution = $map['Resolution'];
        }

        if (isset($map['SuperResolution'])) {
            $model->superResolution = superResolution::fromMap($map['SuperResolution']);
        }

        return $model;
    }
}
