<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aiad\V20261022\Models;

use AlibabaCloud\Dara\Model;

class SubmitAiGenerationWithSuperResolutionJobShrinkRequest extends Model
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
     * @var string
     */
    public $inputAssetsShrink;

    /**
     * @var string
     */
    public $jobParamsShrink;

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
     * @var string
     */
    public $superResolutionShrink;
    protected $_name = [
        'aspectRatio' => 'AspectRatio',
        'clientToken' => 'ClientToken',
        'duration' => 'Duration',
        'inputAssetsShrink' => 'InputAssets',
        'jobParamsShrink' => 'JobParams',
        'jobType' => 'JobType',
        'model' => 'Model',
        'prompt' => 'Prompt',
        'resolution' => 'Resolution',
        'superResolutionShrink' => 'SuperResolution',
    ];

    public function validate()
    {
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

        if (null !== $this->inputAssetsShrink) {
            $res['InputAssets'] = $this->inputAssetsShrink;
        }

        if (null !== $this->jobParamsShrink) {
            $res['JobParams'] = $this->jobParamsShrink;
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

        if (null !== $this->superResolutionShrink) {
            $res['SuperResolution'] = $this->superResolutionShrink;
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
            $model->inputAssetsShrink = $map['InputAssets'];
        }

        if (isset($map['JobParams'])) {
            $model->jobParamsShrink = $map['JobParams'];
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
            $model->superResolutionShrink = $map['SuperResolution'];
        }

        return $model;
    }
}
