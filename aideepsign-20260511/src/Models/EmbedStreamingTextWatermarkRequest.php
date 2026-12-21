<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AIDeepSign\V20260511\Models;

use AlibabaCloud\Dara\Model;

class EmbedStreamingTextWatermarkRequest extends Model
{
    /**
     * @var string
     */
    public $content;

    /**
     * @var int
     */
    public $contentCommittedBytes;

    /**
     * @var bool
     */
    public $isFinal;

    /**
     * @var string
     */
    public $prompt;

    /**
     * @var bool
     */
    public $reasoningClosed;

    /**
     * @var int
     */
    public $reasoningCommittedBytes;

    /**
     * @var string
     */
    public $reasoningContent;

    /**
     * @var string
     */
    public $subkey;

    /**
     * @var string
     */
    public $watermarkedContent;

    /**
     * @var string
     */
    public $watermarkedReasoningContent;
    protected $_name = [
        'content' => 'Content',
        'contentCommittedBytes' => 'ContentCommittedBytes',
        'isFinal' => 'IsFinal',
        'prompt' => 'Prompt',
        'reasoningClosed' => 'ReasoningClosed',
        'reasoningCommittedBytes' => 'ReasoningCommittedBytes',
        'reasoningContent' => 'ReasoningContent',
        'subkey' => 'Subkey',
        'watermarkedContent' => 'WatermarkedContent',
        'watermarkedReasoningContent' => 'WatermarkedReasoningContent',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->content) {
            $res['Content'] = $this->content;
        }

        if (null !== $this->contentCommittedBytes) {
            $res['ContentCommittedBytes'] = $this->contentCommittedBytes;
        }

        if (null !== $this->isFinal) {
            $res['IsFinal'] = $this->isFinal;
        }

        if (null !== $this->prompt) {
            $res['Prompt'] = $this->prompt;
        }

        if (null !== $this->reasoningClosed) {
            $res['ReasoningClosed'] = $this->reasoningClosed;
        }

        if (null !== $this->reasoningCommittedBytes) {
            $res['ReasoningCommittedBytes'] = $this->reasoningCommittedBytes;
        }

        if (null !== $this->reasoningContent) {
            $res['ReasoningContent'] = $this->reasoningContent;
        }

        if (null !== $this->subkey) {
            $res['Subkey'] = $this->subkey;
        }

        if (null !== $this->watermarkedContent) {
            $res['WatermarkedContent'] = $this->watermarkedContent;
        }

        if (null !== $this->watermarkedReasoningContent) {
            $res['WatermarkedReasoningContent'] = $this->watermarkedReasoningContent;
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
        if (isset($map['Content'])) {
            $model->content = $map['Content'];
        }

        if (isset($map['ContentCommittedBytes'])) {
            $model->contentCommittedBytes = $map['ContentCommittedBytes'];
        }

        if (isset($map['IsFinal'])) {
            $model->isFinal = $map['IsFinal'];
        }

        if (isset($map['Prompt'])) {
            $model->prompt = $map['Prompt'];
        }

        if (isset($map['ReasoningClosed'])) {
            $model->reasoningClosed = $map['ReasoningClosed'];
        }

        if (isset($map['ReasoningCommittedBytes'])) {
            $model->reasoningCommittedBytes = $map['ReasoningCommittedBytes'];
        }

        if (isset($map['ReasoningContent'])) {
            $model->reasoningContent = $map['ReasoningContent'];
        }

        if (isset($map['Subkey'])) {
            $model->subkey = $map['Subkey'];
        }

        if (isset($map['WatermarkedContent'])) {
            $model->watermarkedContent = $map['WatermarkedContent'];
        }

        if (isset($map['WatermarkedReasoningContent'])) {
            $model->watermarkedReasoningContent = $map['WatermarkedReasoningContent'];
        }

        return $model;
    }
}
