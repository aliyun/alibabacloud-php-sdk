<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\UpdateModelRequestRateLimitResponseBody\data;

use AlibabaCloud\Dara\Model;

class consumerGroups extends Model
{
    /**
     * @var string
     */
    public $consumerGroupId;

    /**
     * @var int
     */
    public $rpm;
    protected $_name = [
        'consumerGroupId' => 'consumerGroupId',
        'rpm' => 'rpm',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->consumerGroupId) {
            $res['consumerGroupId'] = $this->consumerGroupId;
        }

        if (null !== $this->rpm) {
            $res['rpm'] = $this->rpm;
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
        if (isset($map['consumerGroupId'])) {
            $model->consumerGroupId = $map['consumerGroupId'];
        }

        if (isset($map['rpm'])) {
            $model->rpm = $map['rpm'];
        }

        return $model;
    }
}
