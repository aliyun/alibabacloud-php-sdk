<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\QwenB2BMed\V20261218\Models\MedicalModelInferenceRequest;

use AlibabaCloud\Dara\Model;

class params extends Model
{
    /**
     * @var string
     */
    public $modelName;

    /**
     * @var bool
     */
    public $outputAudio;

    /**
     * @var float
     */
    public $presencePenalty;

    /**
     * @var string
     */
    public $reasoningEffort;

    /**
     * @var float
     */
    public $repetitionPenalty;

    /**
     * @var bool
     */
    public $responseStreaming;

    /**
     * @var float
     */
    public $temperature;

    /**
     * @var float
     */
    public $topP;
    protected $_name = [
        'modelName' => 'modelName',
        'outputAudio' => 'outputAudio',
        'presencePenalty' => 'presencePenalty',
        'reasoningEffort' => 'reasoningEffort',
        'repetitionPenalty' => 'repetitionPenalty',
        'responseStreaming' => 'responseStreaming',
        'temperature' => 'temperature',
        'topP' => 'topP',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->modelName) {
            $res['modelName'] = $this->modelName;
        }

        if (null !== $this->outputAudio) {
            $res['outputAudio'] = $this->outputAudio;
        }

        if (null !== $this->presencePenalty) {
            $res['presencePenalty'] = $this->presencePenalty;
        }

        if (null !== $this->reasoningEffort) {
            $res['reasoningEffort'] = $this->reasoningEffort;
        }

        if (null !== $this->repetitionPenalty) {
            $res['repetitionPenalty'] = $this->repetitionPenalty;
        }

        if (null !== $this->responseStreaming) {
            $res['responseStreaming'] = $this->responseStreaming;
        }

        if (null !== $this->temperature) {
            $res['temperature'] = $this->temperature;
        }

        if (null !== $this->topP) {
            $res['topP'] = $this->topP;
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
        if (isset($map['modelName'])) {
            $model->modelName = $map['modelName'];
        }

        if (isset($map['outputAudio'])) {
            $model->outputAudio = $map['outputAudio'];
        }

        if (isset($map['presencePenalty'])) {
            $model->presencePenalty = $map['presencePenalty'];
        }

        if (isset($map['reasoningEffort'])) {
            $model->reasoningEffort = $map['reasoningEffort'];
        }

        if (isset($map['repetitionPenalty'])) {
            $model->repetitionPenalty = $map['repetitionPenalty'];
        }

        if (isset($map['responseStreaming'])) {
            $model->responseStreaming = $map['responseStreaming'];
        }

        if (isset($map['temperature'])) {
            $model->temperature = $map['temperature'];
        }

        if (isset($map['topP'])) {
            $model->topP = $map['topP'];
        }

        return $model;
    }
}
