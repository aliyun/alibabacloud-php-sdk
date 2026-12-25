<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class CreateSubscriptionAndNotifyStrategyResponseBody extends Model
{
    /**
     * @var string
     */
    public $requestId;

    /**
     * @var SubscriptionAndNotifyStrategyForModify
     */
    public $subscriptionAndNotifyStrategy;
    protected $_name = [
        'requestId' => 'requestId',
        'subscriptionAndNotifyStrategy' => 'subscriptionAndNotifyStrategy',
    ];

    public function validate()
    {
        if (null !== $this->subscriptionAndNotifyStrategy) {
            $this->subscriptionAndNotifyStrategy->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->subscriptionAndNotifyStrategy) {
            $res['subscriptionAndNotifyStrategy'] = null !== $this->subscriptionAndNotifyStrategy ? $this->subscriptionAndNotifyStrategy->toArray($noStream) : $this->subscriptionAndNotifyStrategy;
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
        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['subscriptionAndNotifyStrategy'])) {
            $model->subscriptionAndNotifyStrategy = SubscriptionAndNotifyStrategyForModify::fromMap($map['subscriptionAndNotifyStrategy']);
        }

        return $model;
    }
}
