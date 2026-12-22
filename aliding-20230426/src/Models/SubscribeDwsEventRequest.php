<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aliding\V20230426\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Aliding\V20230426\Models\SubscribeDwsEventRequest\filterConditions;

class SubscribeDwsEventRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $eventKey;

    /**
     * @var filterConditions[]
     */
    public $filterConditions;

    /**
     * @var string
     */
    public $userId;
    protected $_name = [
        'clientToken' => 'clientToken',
        'eventKey' => 'eventKey',
        'filterConditions' => 'filterConditions',
        'userId' => 'userId',
    ];

    public function validate()
    {
        if (\is_array($this->filterConditions)) {
            Model::validateArray($this->filterConditions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['clientToken'] = $this->clientToken;
        }

        if (null !== $this->eventKey) {
            $res['eventKey'] = $this->eventKey;
        }

        if (null !== $this->filterConditions) {
            if (\is_array($this->filterConditions)) {
                $res['filterConditions'] = [];
                $n1 = 0;
                foreach ($this->filterConditions as $item1) {
                    $res['filterConditions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['clientToken'])) {
            $model->clientToken = $map['clientToken'];
        }

        if (isset($map['eventKey'])) {
            $model->eventKey = $map['eventKey'];
        }

        if (isset($map['filterConditions'])) {
            if (!empty($map['filterConditions'])) {
                $model->filterConditions = [];
                $n1 = 0;
                foreach ($map['filterConditions'] as $item1) {
                    $model->filterConditions[$n1] = filterConditions::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['userId'])) {
            $model->userId = $map['userId'];
        }

        return $model;
    }
}
