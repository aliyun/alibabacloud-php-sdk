<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wafopenapi\V20170930\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeQpsResponseBody\items;
use AlibabaCloud\SDK\Wafopenapi\V20170930\Models\DescribeQpsResponseBody\timeScope;

class DescribeQpsResponseBody extends Model
{
    /**
     * @var items
     */
    public $items;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var timeScope
     */
    public $timeScope;
    protected $_name = [
        'items' => 'Items',
        'requestId' => 'RequestId',
        'timeScope' => 'TimeScope',
    ];

    public function validate()
    {
        if (null !== $this->items) {
            $this->items->validate();
        }
        if (null !== $this->timeScope) {
            $this->timeScope->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->items) {
            $res['Items'] = null !== $this->items ? $this->items->toArray($noStream) : $this->items;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->timeScope) {
            $res['TimeScope'] = null !== $this->timeScope ? $this->timeScope->toArray($noStream) : $this->timeScope;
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
        if (isset($map['Items'])) {
            $model->items = items::fromMap($map['Items']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['TimeScope'])) {
            $model->timeScope = timeScope::fromMap($map['TimeScope']);
        }

        return $model;
    }
}
