<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\ListAiModelSourceModelsResponseBody\data\items;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\ListAiModelSourceModelsResponseBody\data\items\meta\mediaMetering;

class meta extends Model
{
    /**
     * @var int
     */
    public $maxInputTokens;

    /**
     * @var int
     */
    public $maxOutputTokens;

    /**
     * @var int
     */
    public $maxTokens;

    /**
     * @var mediaMetering
     */
    public $mediaMetering;

    /**
     * @var string
     */
    public $mediaTemplate;

    /**
     * @var string[]
     */
    public $supportedInputModalities;

    /**
     * @var string[]
     */
    public $supportedOutputModalities;

    /**
     * @var int[]
     */
    public $usageWeights;
    protected $_name = [
        'maxInputTokens' => 'maxInputTokens',
        'maxOutputTokens' => 'maxOutputTokens',
        'maxTokens' => 'maxTokens',
        'mediaMetering' => 'mediaMetering',
        'mediaTemplate' => 'mediaTemplate',
        'supportedInputModalities' => 'supportedInputModalities',
        'supportedOutputModalities' => 'supportedOutputModalities',
        'usageWeights' => 'usageWeights',
    ];

    public function validate()
    {
        if (null !== $this->mediaMetering) {
            $this->mediaMetering->validate();
        }
        if (\is_array($this->supportedInputModalities)) {
            Model::validateArray($this->supportedInputModalities);
        }
        if (\is_array($this->supportedOutputModalities)) {
            Model::validateArray($this->supportedOutputModalities);
        }
        if (\is_array($this->usageWeights)) {
            Model::validateArray($this->usageWeights);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->maxInputTokens) {
            $res['maxInputTokens'] = $this->maxInputTokens;
        }

        if (null !== $this->maxOutputTokens) {
            $res['maxOutputTokens'] = $this->maxOutputTokens;
        }

        if (null !== $this->maxTokens) {
            $res['maxTokens'] = $this->maxTokens;
        }

        if (null !== $this->mediaMetering) {
            $res['mediaMetering'] = null !== $this->mediaMetering ? $this->mediaMetering->toArray($noStream) : $this->mediaMetering;
        }

        if (null !== $this->mediaTemplate) {
            $res['mediaTemplate'] = $this->mediaTemplate;
        }

        if (null !== $this->supportedInputModalities) {
            if (\is_array($this->supportedInputModalities)) {
                $res['supportedInputModalities'] = [];
                $n1 = 0;
                foreach ($this->supportedInputModalities as $item1) {
                    $res['supportedInputModalities'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->supportedOutputModalities) {
            if (\is_array($this->supportedOutputModalities)) {
                $res['supportedOutputModalities'] = [];
                $n1 = 0;
                foreach ($this->supportedOutputModalities as $item1) {
                    $res['supportedOutputModalities'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->usageWeights) {
            if (\is_array($this->usageWeights)) {
                $res['usageWeights'] = [];
                foreach ($this->usageWeights as $key1 => $value1) {
                    $res['usageWeights'][$key1] = $value1;
                }
            }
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
        if (isset($map['maxInputTokens'])) {
            $model->maxInputTokens = $map['maxInputTokens'];
        }

        if (isset($map['maxOutputTokens'])) {
            $model->maxOutputTokens = $map['maxOutputTokens'];
        }

        if (isset($map['maxTokens'])) {
            $model->maxTokens = $map['maxTokens'];
        }

        if (isset($map['mediaMetering'])) {
            $model->mediaMetering = mediaMetering::fromMap($map['mediaMetering']);
        }

        if (isset($map['mediaTemplate'])) {
            $model->mediaTemplate = $map['mediaTemplate'];
        }

        if (isset($map['supportedInputModalities'])) {
            if (!empty($map['supportedInputModalities'])) {
                $model->supportedInputModalities = [];
                $n1 = 0;
                foreach ($map['supportedInputModalities'] as $item1) {
                    $model->supportedInputModalities[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['supportedOutputModalities'])) {
            if (!empty($map['supportedOutputModalities'])) {
                $model->supportedOutputModalities = [];
                $n1 = 0;
                foreach ($map['supportedOutputModalities'] as $item1) {
                    $model->supportedOutputModalities[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['usageWeights'])) {
            if (!empty($map['usageWeights'])) {
                $model->usageWeights = [];
                foreach ($map['usageWeights'] as $key1 => $value1) {
                    $model->usageWeights[$key1] = $value1;
                }
            }
        }

        return $model;
    }
}
