<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models;

use AlibabaCloud\Dara\Model;

class CreateGymResponseBody extends Model
{
    /**
     * @var Gym
     */
    public $gym;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'gym' => 'gym',
        'requestId' => 'requestId',
    ];

    public function validate()
    {
        if (null !== $this->gym) {
            $this->gym->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->gym) {
            $res['gym'] = null !== $this->gym ? $this->gym->toArray($noStream) : $this->gym;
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
        if (isset($map['gym'])) {
            $model->gym = Gym::fromMap($map['gym']);
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        return $model;
    }
}
