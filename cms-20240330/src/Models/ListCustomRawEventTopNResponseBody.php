<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListCustomRawEventTopNResponseBody extends Model
{
    /**
     * @var string[]
     */
    public $eventList;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'eventList' => 'eventList',
        'requestId' => 'requestId',
    ];

    public function validate()
    {
        if (\is_array($this->eventList)) {
            Model::validateArray($this->eventList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->eventList) {
            if (\is_array($this->eventList)) {
                $res['eventList'] = [];
                $n1 = 0;
                foreach ($this->eventList as $item1) {
                    $res['eventList'][$n1] = $item1;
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
        if (isset($map['eventList'])) {
            if (!empty($map['eventList'])) {
                $model->eventList = [];
                $n1 = 0;
                foreach ($map['eventList'] as $item1) {
                    $model->eventList[$n1] = $item1;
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
