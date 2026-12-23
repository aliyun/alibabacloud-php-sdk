<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\ListSessionScanMessagesResponseBody\items;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\ListSessionScanMessagesResponseBody\unacceptedGenerations;

class ListSessionScanMessagesResponseBody extends Model
{
    /**
     * @var string
     */
    public $blockedReason;

    /**
     * @var bool
     */
    public $canContinue;

    /**
     * @var string
     */
    public $code;

    /**
     * @var bool
     */
    public $hasMore;

    /**
     * @var string
     */
    public $initialAssistantMessageId;

    /**
     * @var items[]
     */
    public $items;

    /**
     * @var string
     */
    public $message;

    /**
     * @var string
     */
    public $nextBeforeFailedGenerationId;

    /**
     * @var string
     */
    public $nextBeforeMessageId;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var unacceptedGenerations[]
     */
    public $unacceptedGenerations;
    protected $_name = [
        'blockedReason' => 'blockedReason',
        'canContinue' => 'canContinue',
        'code' => 'code',
        'hasMore' => 'hasMore',
        'initialAssistantMessageId' => 'initialAssistantMessageId',
        'items' => 'items',
        'message' => 'message',
        'nextBeforeFailedGenerationId' => 'nextBeforeFailedGenerationId',
        'nextBeforeMessageId' => 'nextBeforeMessageId',
        'requestId' => 'requestId',
        'unacceptedGenerations' => 'unacceptedGenerations',
    ];

    public function validate()
    {
        if (\is_array($this->items)) {
            Model::validateArray($this->items);
        }
        if (\is_array($this->unacceptedGenerations)) {
            Model::validateArray($this->unacceptedGenerations);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->blockedReason) {
            $res['blockedReason'] = $this->blockedReason;
        }

        if (null !== $this->canContinue) {
            $res['canContinue'] = $this->canContinue;
        }

        if (null !== $this->code) {
            $res['code'] = $this->code;
        }

        if (null !== $this->hasMore) {
            $res['hasMore'] = $this->hasMore;
        }

        if (null !== $this->initialAssistantMessageId) {
            $res['initialAssistantMessageId'] = $this->initialAssistantMessageId;
        }

        if (null !== $this->items) {
            if (\is_array($this->items)) {
                $res['items'] = [];
                $n1 = 0;
                foreach ($this->items as $item1) {
                    $res['items'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->nextBeforeFailedGenerationId) {
            $res['nextBeforeFailedGenerationId'] = $this->nextBeforeFailedGenerationId;
        }

        if (null !== $this->nextBeforeMessageId) {
            $res['nextBeforeMessageId'] = $this->nextBeforeMessageId;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->unacceptedGenerations) {
            if (\is_array($this->unacceptedGenerations)) {
                $res['unacceptedGenerations'] = [];
                $n1 = 0;
                foreach ($this->unacceptedGenerations as $item1) {
                    $res['unacceptedGenerations'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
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
        if (isset($map['blockedReason'])) {
            $model->blockedReason = $map['blockedReason'];
        }

        if (isset($map['canContinue'])) {
            $model->canContinue = $map['canContinue'];
        }

        if (isset($map['code'])) {
            $model->code = $map['code'];
        }

        if (isset($map['hasMore'])) {
            $model->hasMore = $map['hasMore'];
        }

        if (isset($map['initialAssistantMessageId'])) {
            $model->initialAssistantMessageId = $map['initialAssistantMessageId'];
        }

        if (isset($map['items'])) {
            if (!empty($map['items'])) {
                $model->items = [];
                $n1 = 0;
                foreach ($map['items'] as $item1) {
                    $model->items[$n1] = items::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['nextBeforeFailedGenerationId'])) {
            $model->nextBeforeFailedGenerationId = $map['nextBeforeFailedGenerationId'];
        }

        if (isset($map['nextBeforeMessageId'])) {
            $model->nextBeforeMessageId = $map['nextBeforeMessageId'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['unacceptedGenerations'])) {
            if (!empty($map['unacceptedGenerations'])) {
                $model->unacceptedGenerations = [];
                $n1 = 0;
                foreach ($map['unacceptedGenerations'] as $item1) {
                    $model->unacceptedGenerations[$n1] = unacceptedGenerations::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
