<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\BDRC\V20230808\Models;

use AlibabaCloud\Dara\Model;

class StreamAgentEventsRequest extends Model
{
    /**
     * @var string
     */
    public $lastEventId;
    protected $_name = [
        'lastEventId' => 'LastEventId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->lastEventId) {
            $res['LastEventId'] = $this->lastEventId;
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
        if (isset($map['LastEventId'])) {
            $model->lastEventId = $map['LastEventId'];
        }

        return $model;
    }
}
