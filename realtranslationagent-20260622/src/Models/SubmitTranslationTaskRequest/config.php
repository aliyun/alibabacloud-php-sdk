<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RealTranslationAgent\V20260622\Models\SubmitTranslationTaskRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\RealTranslationAgent\V20260622\Models\SubmitTranslationTaskRequest\config\videoOutput;

class config extends Model
{
    /**
     * @var string
     */
    public $agent;

    /**
     * @var string
     */
    public $agentId;

    /**
     * @var string
     */
    public $font;

    /**
     * @var string
     */
    public $sourceLanguage;

    /**
     * @var string
     */
    public $style;

    /**
     * @var string
     */
    public $targetLanguage;

    /**
     * @var videoOutput
     */
    public $videoOutput;
    protected $_name = [
        'agent' => 'Agent',
        'agentId' => 'AgentId',
        'font' => 'Font',
        'sourceLanguage' => 'SourceLanguage',
        'style' => 'Style',
        'targetLanguage' => 'TargetLanguage',
        'videoOutput' => 'VideoOutput',
    ];

    public function validate()
    {
        if (null !== $this->videoOutput) {
            $this->videoOutput->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agent) {
            $res['Agent'] = $this->agent;
        }

        if (null !== $this->agentId) {
            $res['AgentId'] = $this->agentId;
        }

        if (null !== $this->font) {
            $res['Font'] = $this->font;
        }

        if (null !== $this->sourceLanguage) {
            $res['SourceLanguage'] = $this->sourceLanguage;
        }

        if (null !== $this->style) {
            $res['Style'] = $this->style;
        }

        if (null !== $this->targetLanguage) {
            $res['TargetLanguage'] = $this->targetLanguage;
        }

        if (null !== $this->videoOutput) {
            $res['VideoOutput'] = null !== $this->videoOutput ? $this->videoOutput->toArray($noStream) : $this->videoOutput;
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
        if (isset($map['Agent'])) {
            $model->agent = $map['Agent'];
        }

        if (isset($map['AgentId'])) {
            $model->agentId = $map['AgentId'];
        }

        if (isset($map['Font'])) {
            $model->font = $map['Font'];
        }

        if (isset($map['SourceLanguage'])) {
            $model->sourceLanguage = $map['SourceLanguage'];
        }

        if (isset($map['Style'])) {
            $model->style = $map['Style'];
        }

        if (isset($map['TargetLanguage'])) {
            $model->targetLanguage = $map['TargetLanguage'];
        }

        if (isset($map['VideoOutput'])) {
            $model->videoOutput = videoOutput::fromMap($map['VideoOutput']);
        }

        return $model;
    }
}
