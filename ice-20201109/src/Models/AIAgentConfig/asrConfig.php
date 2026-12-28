<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ICE\V20201109\Models\AIAgentConfig;

use AlibabaCloud\Dara\Model;

class asrConfig extends Model
{
    /**
     * @var string
     */
    public $asrContext;

    /**
     * @var string
     */
    public $asrDynamicContext;

    /**
     * @var string[]
     */
    public $asrHotWords;

    /**
     * @var string
     */
    public $asrLanguageId;

    /**
     * @var int
     */
    public $asrMaxSilence;

    /**
     * @var string
     */
    public $asrVocabulary;

    /**
     * @var string
     */
    public $customParams;

    /**
     * @var int
     */
    public $vadDuration;

    /**
     * @var int
     */
    public $vadLevel;

    /**
     * @var string
     */
    public $vadModel;
    protected $_name = [
        'asrContext' => 'AsrContext',
        'asrDynamicContext' => 'AsrDynamicContext',
        'asrHotWords' => 'AsrHotWords',
        'asrLanguageId' => 'AsrLanguageId',
        'asrMaxSilence' => 'AsrMaxSilence',
        'asrVocabulary' => 'AsrVocabulary',
        'customParams' => 'CustomParams',
        'vadDuration' => 'VadDuration',
        'vadLevel' => 'VadLevel',
        'vadModel' => 'VadModel',
    ];

    public function validate()
    {
        if (\is_array($this->asrHotWords)) {
            Model::validateArray($this->asrHotWords);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->asrContext) {
            $res['AsrContext'] = $this->asrContext;
        }

        if (null !== $this->asrDynamicContext) {
            $res['AsrDynamicContext'] = $this->asrDynamicContext;
        }

        if (null !== $this->asrHotWords) {
            if (\is_array($this->asrHotWords)) {
                $res['AsrHotWords'] = [];
                $n1 = 0;
                foreach ($this->asrHotWords as $item1) {
                    $res['AsrHotWords'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->asrLanguageId) {
            $res['AsrLanguageId'] = $this->asrLanguageId;
        }

        if (null !== $this->asrMaxSilence) {
            $res['AsrMaxSilence'] = $this->asrMaxSilence;
        }

        if (null !== $this->asrVocabulary) {
            $res['AsrVocabulary'] = $this->asrVocabulary;
        }

        if (null !== $this->customParams) {
            $res['CustomParams'] = $this->customParams;
        }

        if (null !== $this->vadDuration) {
            $res['VadDuration'] = $this->vadDuration;
        }

        if (null !== $this->vadLevel) {
            $res['VadLevel'] = $this->vadLevel;
        }

        if (null !== $this->vadModel) {
            $res['VadModel'] = $this->vadModel;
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
        if (isset($map['AsrContext'])) {
            $model->asrContext = $map['AsrContext'];
        }

        if (isset($map['AsrDynamicContext'])) {
            $model->asrDynamicContext = $map['AsrDynamicContext'];
        }

        if (isset($map['AsrHotWords'])) {
            if (!empty($map['AsrHotWords'])) {
                $model->asrHotWords = [];
                $n1 = 0;
                foreach ($map['AsrHotWords'] as $item1) {
                    $model->asrHotWords[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['AsrLanguageId'])) {
            $model->asrLanguageId = $map['AsrLanguageId'];
        }

        if (isset($map['AsrMaxSilence'])) {
            $model->asrMaxSilence = $map['AsrMaxSilence'];
        }

        if (isset($map['AsrVocabulary'])) {
            $model->asrVocabulary = $map['AsrVocabulary'];
        }

        if (isset($map['CustomParams'])) {
            $model->customParams = $map['CustomParams'];
        }

        if (isset($map['VadDuration'])) {
            $model->vadDuration = $map['VadDuration'];
        }

        if (isset($map['VadLevel'])) {
            $model->vadLevel = $map['VadLevel'];
        }

        if (isset($map['VadModel'])) {
            $model->vadModel = $map['VadModel'];
        }

        return $model;
    }
}
