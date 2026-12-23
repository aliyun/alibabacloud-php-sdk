<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetSessionScanResultResponseBody\creditConfirmation;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetSessionScanResultResponseBody\items;

class GetSessionScanResultResponseBody extends Model
{
    /**
     * @var string
     */
    public $asOf;

    /**
     * @var string
     */
    public $assistantMessageId;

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
     * @var string
     */
    public $content;

    /**
     * @var creditConfirmation
     */
    public $creditConfirmation;

    /**
     * @var string
     */
    public $failureReason;

    /**
     * @var string
     */
    public $generationId;

    /**
     * @var string
     */
    public $generationStatus;

    /**
     * @var items[]
     */
    public $items;

    /**
     * @var string
     */
    public $message;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var bool
     */
    public $partial;

    /**
     * @var bool
     */
    public $ready;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $resultKind;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $taskKey;

    /**
     * @var int
     */
    public $total;
    protected $_name = [
        'asOf' => 'asOf',
        'assistantMessageId' => 'assistantMessageId',
        'blockedReason' => 'blockedReason',
        'canContinue' => 'canContinue',
        'code' => 'code',
        'content' => 'content',
        'creditConfirmation' => 'creditConfirmation',
        'failureReason' => 'failureReason',
        'generationId' => 'generationId',
        'generationStatus' => 'generationStatus',
        'items' => 'items',
        'message' => 'message',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'partial' => 'partial',
        'ready' => 'ready',
        'requestId' => 'requestId',
        'resultKind' => 'resultKind',
        'status' => 'status',
        'taskKey' => 'taskKey',
        'total' => 'total',
    ];

    public function validate()
    {
        if (null !== $this->creditConfirmation) {
            $this->creditConfirmation->validate();
        }
        if (\is_array($this->items)) {
            Model::validateArray($this->items);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->asOf) {
            $res['asOf'] = $this->asOf;
        }

        if (null !== $this->assistantMessageId) {
            $res['assistantMessageId'] = $this->assistantMessageId;
        }

        if (null !== $this->blockedReason) {
            $res['blockedReason'] = $this->blockedReason;
        }

        if (null !== $this->canContinue) {
            $res['canContinue'] = $this->canContinue;
        }

        if (null !== $this->code) {
            $res['code'] = $this->code;
        }

        if (null !== $this->content) {
            $res['content'] = $this->content;
        }

        if (null !== $this->creditConfirmation) {
            $res['creditConfirmation'] = null !== $this->creditConfirmation ? $this->creditConfirmation->toArray($noStream) : $this->creditConfirmation;
        }

        if (null !== $this->failureReason) {
            $res['failureReason'] = $this->failureReason;
        }

        if (null !== $this->generationId) {
            $res['generationId'] = $this->generationId;
        }

        if (null !== $this->generationStatus) {
            $res['generationStatus'] = $this->generationStatus;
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

        if (null !== $this->pageNumber) {
            $res['pageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['pageSize'] = $this->pageSize;
        }

        if (null !== $this->partial) {
            $res['partial'] = $this->partial;
        }

        if (null !== $this->ready) {
            $res['ready'] = $this->ready;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->resultKind) {
            $res['resultKind'] = $this->resultKind;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->taskKey) {
            $res['taskKey'] = $this->taskKey;
        }

        if (null !== $this->total) {
            $res['total'] = $this->total;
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
        if (isset($map['asOf'])) {
            $model->asOf = $map['asOf'];
        }

        if (isset($map['assistantMessageId'])) {
            $model->assistantMessageId = $map['assistantMessageId'];
        }

        if (isset($map['blockedReason'])) {
            $model->blockedReason = $map['blockedReason'];
        }

        if (isset($map['canContinue'])) {
            $model->canContinue = $map['canContinue'];
        }

        if (isset($map['code'])) {
            $model->code = $map['code'];
        }

        if (isset($map['content'])) {
            $model->content = $map['content'];
        }

        if (isset($map['creditConfirmation'])) {
            $model->creditConfirmation = creditConfirmation::fromMap($map['creditConfirmation']);
        }

        if (isset($map['failureReason'])) {
            $model->failureReason = $map['failureReason'];
        }

        if (isset($map['generationId'])) {
            $model->generationId = $map['generationId'];
        }

        if (isset($map['generationStatus'])) {
            $model->generationStatus = $map['generationStatus'];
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

        if (isset($map['pageNumber'])) {
            $model->pageNumber = $map['pageNumber'];
        }

        if (isset($map['pageSize'])) {
            $model->pageSize = $map['pageSize'];
        }

        if (isset($map['partial'])) {
            $model->partial = $map['partial'];
        }

        if (isset($map['ready'])) {
            $model->ready = $map['ready'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['resultKind'])) {
            $model->resultKind = $map['resultKind'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['taskKey'])) {
            $model->taskKey = $map['taskKey'];
        }

        if (isset($map['total'])) {
            $model->total = $map['total'];
        }

        return $model;
    }
}
