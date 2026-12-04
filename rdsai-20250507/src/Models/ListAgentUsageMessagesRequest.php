<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models;

use AlibabaCloud\Dara\Model;

class ListAgentUsageMessagesRequest extends Model
{
    /**
     * @var string
     */
    public $conversationId;

    /**
     * @var string
     */
    public $cursor;

    /**
     * @var int
     */
    public $limit;

    /**
     * @var string
     */
    public $modelIds;

    /**
     * @var string
     */
    public $month;
    protected $_name = [
        'conversationId' => 'ConversationId',
        'cursor' => 'Cursor',
        'limit' => 'Limit',
        'modelIds' => 'ModelIds',
        'month' => 'Month',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->conversationId) {
            $res['ConversationId'] = $this->conversationId;
        }

        if (null !== $this->cursor) {
            $res['Cursor'] = $this->cursor;
        }

        if (null !== $this->limit) {
            $res['Limit'] = $this->limit;
        }

        if (null !== $this->modelIds) {
            $res['ModelIds'] = $this->modelIds;
        }

        if (null !== $this->month) {
            $res['Month'] = $this->month;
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
        if (isset($map['ConversationId'])) {
            $model->conversationId = $map['ConversationId'];
        }

        if (isset($map['Cursor'])) {
            $model->cursor = $map['Cursor'];
        }

        if (isset($map['Limit'])) {
            $model->limit = $map['Limit'];
        }

        if (isset($map['ModelIds'])) {
            $model->modelIds = $map['ModelIds'];
        }

        if (isset($map['Month'])) {
            $model->month = $map['Month'];
        }

        return $model;
    }
}
