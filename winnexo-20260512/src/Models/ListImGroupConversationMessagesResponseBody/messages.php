<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\ListImGroupConversationMessagesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\ListImGroupConversationMessagesResponseBody\messages\forkSource;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\ListImGroupConversationMessagesResponseBody\messages\roundUsage;

class messages extends Model
{
    /**
     * @var string
     */
    public $content;

    /**
     * @var bool
     */
    public $contextCleared;

    /**
     * @var string
     */
    public $diagnosisSegment;

    /**
     * @var forkSource
     */
    public $forkSource;

    /**
     * @var bool
     */
    public $fromShare;

    /**
     * @var string
     */
    public $id;

    /**
     * @var bool
     */
    public $isForkBoundary;

    /**
     * @var mixed[]
     */
    public $metadata;

    /**
     * @var string
     */
    public $object;

    /**
     * @var string
     */
    public $role;

    /**
     * @var roundUsage
     */
    public $roundUsage;

    /**
     * @var string
     */
    public $senderAvatar;

    /**
     * @var string
     */
    public $senderId;

    /**
     * @var string
     */
    public $senderName;

    /**
     * @var string
     */
    public $senderType;

    /**
     * @var string
     */
    public $shareUserName;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $traceId;

    /**
     * @var int
     */
    public $updateAt;

    /**
     * @var string
     */
    public $userFeedback;
    protected $_name = [
        'content' => 'content',
        'contextCleared' => 'contextCleared',
        'diagnosisSegment' => 'diagnosisSegment',
        'forkSource' => 'forkSource',
        'fromShare' => 'fromShare',
        'id' => 'id',
        'isForkBoundary' => 'isForkBoundary',
        'metadata' => 'metadata',
        'object' => 'object',
        'role' => 'role',
        'roundUsage' => 'roundUsage',
        'senderAvatar' => 'senderAvatar',
        'senderId' => 'senderId',
        'senderName' => 'senderName',
        'senderType' => 'senderType',
        'shareUserName' => 'shareUserName',
        'status' => 'status',
        'traceId' => 'traceId',
        'updateAt' => 'updateAt',
        'userFeedback' => 'userFeedback',
    ];

    public function validate()
    {
        if (null !== $this->forkSource) {
            $this->forkSource->validate();
        }
        if (\is_array($this->metadata)) {
            Model::validateArray($this->metadata);
        }
        if (null !== $this->roundUsage) {
            $this->roundUsage->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->content) {
            $res['content'] = $this->content;
        }

        if (null !== $this->contextCleared) {
            $res['contextCleared'] = $this->contextCleared;
        }

        if (null !== $this->diagnosisSegment) {
            $res['diagnosisSegment'] = $this->diagnosisSegment;
        }

        if (null !== $this->forkSource) {
            $res['forkSource'] = null !== $this->forkSource ? $this->forkSource->toArray($noStream) : $this->forkSource;
        }

        if (null !== $this->fromShare) {
            $res['fromShare'] = $this->fromShare;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->isForkBoundary) {
            $res['isForkBoundary'] = $this->isForkBoundary;
        }

        if (null !== $this->metadata) {
            if (\is_array($this->metadata)) {
                $res['metadata'] = [];
                foreach ($this->metadata as $key1 => $value1) {
                    $res['metadata'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->object) {
            $res['object'] = $this->object;
        }

        if (null !== $this->role) {
            $res['role'] = $this->role;
        }

        if (null !== $this->roundUsage) {
            $res['roundUsage'] = null !== $this->roundUsage ? $this->roundUsage->toArray($noStream) : $this->roundUsage;
        }

        if (null !== $this->senderAvatar) {
            $res['senderAvatar'] = $this->senderAvatar;
        }

        if (null !== $this->senderId) {
            $res['senderId'] = $this->senderId;
        }

        if (null !== $this->senderName) {
            $res['senderName'] = $this->senderName;
        }

        if (null !== $this->senderType) {
            $res['senderType'] = $this->senderType;
        }

        if (null !== $this->shareUserName) {
            $res['shareUserName'] = $this->shareUserName;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->traceId) {
            $res['traceId'] = $this->traceId;
        }

        if (null !== $this->updateAt) {
            $res['updateAt'] = $this->updateAt;
        }

        if (null !== $this->userFeedback) {
            $res['userFeedback'] = $this->userFeedback;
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
        if (isset($map['content'])) {
            $model->content = $map['content'];
        }

        if (isset($map['contextCleared'])) {
            $model->contextCleared = $map['contextCleared'];
        }

        if (isset($map['diagnosisSegment'])) {
            $model->diagnosisSegment = $map['diagnosisSegment'];
        }

        if (isset($map['forkSource'])) {
            $model->forkSource = forkSource::fromMap($map['forkSource']);
        }

        if (isset($map['fromShare'])) {
            $model->fromShare = $map['fromShare'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['isForkBoundary'])) {
            $model->isForkBoundary = $map['isForkBoundary'];
        }

        if (isset($map['metadata'])) {
            if (!empty($map['metadata'])) {
                $model->metadata = [];
                foreach ($map['metadata'] as $key1 => $value1) {
                    $model->metadata[$key1] = $value1;
                }
            }
        }

        if (isset($map['object'])) {
            $model->object = $map['object'];
        }

        if (isset($map['role'])) {
            $model->role = $map['role'];
        }

        if (isset($map['roundUsage'])) {
            $model->roundUsage = roundUsage::fromMap($map['roundUsage']);
        }

        if (isset($map['senderAvatar'])) {
            $model->senderAvatar = $map['senderAvatar'];
        }

        if (isset($map['senderId'])) {
            $model->senderId = $map['senderId'];
        }

        if (isset($map['senderName'])) {
            $model->senderName = $map['senderName'];
        }

        if (isset($map['senderType'])) {
            $model->senderType = $map['senderType'];
        }

        if (isset($map['shareUserName'])) {
            $model->shareUserName = $map['shareUserName'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['traceId'])) {
            $model->traceId = $map['traceId'];
        }

        if (isset($map['updateAt'])) {
            $model->updateAt = $map['updateAt'];
        }

        if (isset($map['userFeedback'])) {
            $model->userFeedback = $map['userFeedback'];
        }

        return $model;
    }
}
