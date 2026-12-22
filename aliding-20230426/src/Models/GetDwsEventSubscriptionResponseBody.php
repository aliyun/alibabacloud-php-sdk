<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aliding\V20230426\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Aliding\V20230426\Models\GetDwsEventSubscriptionResponseBody\items;

class GetDwsEventSubscriptionResponseBody extends Model
{
    /**
     * @var int
     */
    public $activeItemCount;

    /**
     * @var string
     */
    public $eventKey;

    /**
     * @var int
     */
    public $gmtCreate;

    /**
     * @var int
     */
    public $gmtModified;

    /**
     * @var items[]
     */
    public $items;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $state;

    /**
     * @var string
     */
    public $subscriptionId;

    /**
     * @var int
     */
    public $totalItemCount;

    /**
     * @var string
     */
    public $userId;
    protected $_name = [
        'activeItemCount' => 'activeItemCount',
        'eventKey' => 'eventKey',
        'gmtCreate' => 'gmtCreate',
        'gmtModified' => 'gmtModified',
        'items' => 'items',
        'requestId' => 'requestId',
        'state' => 'state',
        'subscriptionId' => 'subscriptionId',
        'totalItemCount' => 'totalItemCount',
        'userId' => 'userId',
    ];

    public function validate()
    {
        if (\is_array($this->items)) {
            Model::validateArray($this->items);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->activeItemCount) {
            $res['activeItemCount'] = $this->activeItemCount;
        }

        if (null !== $this->eventKey) {
            $res['eventKey'] = $this->eventKey;
        }

        if (null !== $this->gmtCreate) {
            $res['gmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['gmtModified'] = $this->gmtModified;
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

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->state) {
            $res['state'] = $this->state;
        }

        if (null !== $this->subscriptionId) {
            $res['subscriptionId'] = $this->subscriptionId;
        }

        if (null !== $this->totalItemCount) {
            $res['totalItemCount'] = $this->totalItemCount;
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
        if (isset($map['activeItemCount'])) {
            $model->activeItemCount = $map['activeItemCount'];
        }

        if (isset($map['eventKey'])) {
            $model->eventKey = $map['eventKey'];
        }

        if (isset($map['gmtCreate'])) {
            $model->gmtCreate = $map['gmtCreate'];
        }

        if (isset($map['gmtModified'])) {
            $model->gmtModified = $map['gmtModified'];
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

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['state'])) {
            $model->state = $map['state'];
        }

        if (isset($map['subscriptionId'])) {
            $model->subscriptionId = $map['subscriptionId'];
        }

        if (isset($map['totalItemCount'])) {
            $model->totalItemCount = $map['totalItemCount'];
        }

        if (isset($map['userId'])) {
            $model->userId = $map['userId'];
        }

        return $model;
    }
}
