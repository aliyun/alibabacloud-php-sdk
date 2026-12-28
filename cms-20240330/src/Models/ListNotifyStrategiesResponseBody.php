<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListNotifyStrategiesResponseBody extends Model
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
     * @var NotifyStrategyForView[]
     */
    public $notifyStrategyList;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'notifyStrategyList' => 'notifyStrategyList',
        'requestId' => 'requestId',
    ];

    public function validate()
    {
        if (\is_array($this->notifyStrategyList)) {
            Model::validateArray($this->notifyStrategyList);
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

        if (null !== $this->notifyStrategyList) {
            if (\is_array($this->notifyStrategyList)) {
                $res['notifyStrategyList'] = [];
                $n1 = 0;
                foreach ($this->notifyStrategyList as $item1) {
                    $res['notifyStrategyList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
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

        if (isset($map['notifyStrategyList'])) {
            if (!empty($map['notifyStrategyList'])) {
                $model->notifyStrategyList = [];
                $n1 = 0;
                foreach ($map['notifyStrategyList'] as $item1) {
                    $model->notifyStrategyList[$n1] = NotifyStrategyForView::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        return $model;
    }
}
