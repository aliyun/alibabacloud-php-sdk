<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListSubscriptionAndNotifyStrategiesResponseBody extends Model
{
    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var SubscriptionAndNotifyStrategyForListView[]
     */
    public $subscriptionAndNotifyStrategyList;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'requestId' => 'requestId',
        'subscriptionAndNotifyStrategyList' => 'subscriptionAndNotifyStrategyList',
        'totalCount' => 'totalCount',
    ];

    public function validate()
    {
        if (\is_array($this->subscriptionAndNotifyStrategyList)) {
            Model::validateArray($this->subscriptionAndNotifyStrategyList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->subscriptionAndNotifyStrategyList) {
            if (\is_array($this->subscriptionAndNotifyStrategyList)) {
                $res['subscriptionAndNotifyStrategyList'] = [];
                $n1 = 0;
                foreach ($this->subscriptionAndNotifyStrategyList as $item1) {
                    $res['subscriptionAndNotifyStrategyList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->totalCount) {
            $res['totalCount'] = $this->totalCount;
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
        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['subscriptionAndNotifyStrategyList'])) {
            if (!empty($map['subscriptionAndNotifyStrategyList'])) {
                $model->subscriptionAndNotifyStrategyList = [];
                $n1 = 0;
                foreach ($map['subscriptionAndNotifyStrategyList'] as $item1) {
                    $model->subscriptionAndNotifyStrategyList[$n1] = SubscriptionAndNotifyStrategyForListView::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['totalCount'])) {
            $model->totalCount = $map['totalCount'];
        }

        return $model;
    }
}
