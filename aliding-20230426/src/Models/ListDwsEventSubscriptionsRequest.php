<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aliding\V20230426\Models;

use AlibabaCloud\Dara\Model;

class ListDwsEventSubscriptionsRequest extends Model
{
    /**
     * @var int
     */
    public $cursorId;

    /**
     * @var string
     */
    public $eventKey;

    /**
     * @var bool
     */
    public $includeItems;

    /**
     * @var int
     */
    public $limit;

    /**
     * @var string
     */
    public $state;

    /**
     * @var string
     */
    public $userId;
    protected $_name = [
        'cursorId' => 'cursorId',
        'eventKey' => 'eventKey',
        'includeItems' => 'includeItems',
        'limit' => 'limit',
        'state' => 'state',
        'userId' => 'userId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cursorId) {
            $res['cursorId'] = $this->cursorId;
        }

        if (null !== $this->eventKey) {
            $res['eventKey'] = $this->eventKey;
        }

        if (null !== $this->includeItems) {
            $res['includeItems'] = $this->includeItems;
        }

        if (null !== $this->limit) {
            $res['limit'] = $this->limit;
        }

        if (null !== $this->state) {
            $res['state'] = $this->state;
        }

        if (null !== $this->userId) {
            $res['userId'] = $this->userId;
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
        if (isset($map['cursorId'])) {
            $model->cursorId = $map['cursorId'];
        }

        if (isset($map['eventKey'])) {
            $model->eventKey = $map['eventKey'];
        }

        if (isset($map['includeItems'])) {
            $model->includeItems = $map['includeItems'];
        }

        if (isset($map['limit'])) {
            $model->limit = $map['limit'];
        }

        if (isset($map['state'])) {
            $model->state = $map['state'];
        }

        if (isset($map['userId'])) {
            $model->userId = $map['userId'];
        }

        return $model;
    }
}
