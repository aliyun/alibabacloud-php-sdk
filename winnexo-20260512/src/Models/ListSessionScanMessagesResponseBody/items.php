<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\ListSessionScanMessagesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\ListSessionScanMessagesResponseBody\items\creditConfirmation;

class items extends Model
{
    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var creditConfirmation
     */
    public $creditConfirmation;

    /**
     * @var string
     */
    public $generationId;

    /**
     * @var string
     */
    public $messageId;

    /**
     * @var string
     */
    public $role;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'content' => 'content',
        'createdAt' => 'createdAt',
        'creditConfirmation' => 'creditConfirmation',
        'generationId' => 'generationId',
        'messageId' => 'messageId',
        'role' => 'role',
        'status' => 'status',
    ];

    public function validate()
    {
        if (null !== $this->creditConfirmation) {
            $this->creditConfirmation->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->content) {
            $res['content'] = $this->content;
        }

        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->creditConfirmation) {
            $res['creditConfirmation'] = null !== $this->creditConfirmation ? $this->creditConfirmation->toArray($noStream) : $this->creditConfirmation;
        }

        if (null !== $this->generationId) {
            $res['generationId'] = $this->generationId;
        }

        if (null !== $this->messageId) {
            $res['messageId'] = $this->messageId;
        }

        if (null !== $this->role) {
            $res['role'] = $this->role;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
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

        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['creditConfirmation'])) {
            $model->creditConfirmation = creditConfirmation::fromMap($map['creditConfirmation']);
        }

        if (isset($map['generationId'])) {
            $model->generationId = $map['generationId'];
        }

        if (isset($map['messageId'])) {
            $model->messageId = $map['messageId'];
        }

        if (isset($map['role'])) {
            $model->role = $map['role'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        return $model;
    }
}
