<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\UpdateModelRequestRateLimitResponseBody\data;

use AlibabaCloud\Dara\Model;

class consumers extends Model
{
    /**
     * @var string
     */
    public $consumerId;

    /**
     * @var int
     */
    public $rpm;
    protected $_name = [
        'consumerId' => 'consumerId',
        'rpm' => 'rpm',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->consumerId) {
            $res['consumerId'] = $this->consumerId;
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
        if (isset($map['consumerId'])) {
            $model->consumerId = $map['consumerId'];
        }

        if (isset($map['rpm'])) {
            $model->rpm = $map['rpm'];
        }

        return $model;
    }
}
