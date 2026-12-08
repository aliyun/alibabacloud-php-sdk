<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AIDeepSign\V20260511\Models;

use AlibabaCloud\Dara\Model;

class EmbedMultiChannelTextWatermarkResponseBody extends Model
{
    /**
     * @var string
     */
    public $code;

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
    public $contentWatermarked;

    /**
     * @var string
     */
    public $httpStatusCode;

    /**
     * @var string
     */
    public $message;

    /**
     * @var int
     */
    public $reasoningCommittedBytes;

    /**
     * @var string
     */
    public $reasoningContent;

    /**
     * @var bool
     */
    public $reasoningWatermarked;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var bool
     */
    public $success;
    protected $_name = [
        'code' => 'Code',
        'content' => 'Content',
        'contentCommittedBytes' => 'ContentCommittedBytes',
        'contentWatermarked' => 'ContentWatermarked',
        'httpStatusCode' => 'HttpStatusCode',
        'message' => 'Message',
        'reasoningCommittedBytes' => 'ReasoningCommittedBytes',
        'reasoningContent' => 'ReasoningContent',
        'reasoningWatermarked' => 'ReasoningWatermarked',
        'requestId' => 'RequestId',
        'success' => 'Success',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->code) {
            $res['Code'] = $this->code;
        }

        if (null !== $this->content) {
            $res['Content'] = $this->content;
        }

        if (null !== $this->contentCommittedBytes) {
            $res['ContentCommittedBytes'] = $this->contentCommittedBytes;
        }

        if (null !== $this->contentWatermarked) {
            $res['ContentWatermarked'] = $this->contentWatermarked;
        }

        if (null !== $this->httpStatusCode) {
            $res['HttpStatusCode'] = $this->httpStatusCode;
        }

        if (null !== $this->message) {
            $res['Message'] = $this->message;
        }

        if (null !== $this->reasoningCommittedBytes) {
            $res['ReasoningCommittedBytes'] = $this->reasoningCommittedBytes;
        }

        if (null !== $this->reasoningContent) {
            $res['ReasoningContent'] = $this->reasoningContent;
        }

        if (null !== $this->reasoningWatermarked) {
            $res['ReasoningWatermarked'] = $this->reasoningWatermarked;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->success) {
            $res['Success'] = $this->success;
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
        if (isset($map['Code'])) {
            $model->code = $map['Code'];
        }

        if (isset($map['Content'])) {
            $model->content = $map['Content'];
        }

        if (isset($map['ContentCommittedBytes'])) {
            $model->contentCommittedBytes = $map['ContentCommittedBytes'];
        }

        if (isset($map['ContentWatermarked'])) {
            $model->contentWatermarked = $map['ContentWatermarked'];
        }

        if (isset($map['HttpStatusCode'])) {
            $model->httpStatusCode = $map['HttpStatusCode'];
        }

        if (isset($map['Message'])) {
            $model->message = $map['Message'];
        }

        if (isset($map['ReasoningCommittedBytes'])) {
            $model->reasoningCommittedBytes = $map['ReasoningCommittedBytes'];
        }

        if (isset($map['ReasoningContent'])) {
            $model->reasoningContent = $map['ReasoningContent'];
        }

        if (isset($map['ReasoningWatermarked'])) {
            $model->reasoningWatermarked = $map['ReasoningWatermarked'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Success'])) {
            $model->success = $map['Success'];
        }

        return $model;
    }
}
