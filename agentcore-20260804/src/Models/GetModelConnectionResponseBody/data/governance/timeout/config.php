<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\GetModelConnectionResponseBody\data\governance\timeout;

use AlibabaCloud\Dara\Model;

class config extends Model
{
    /**
     * @var int
     */
    public $seconds;
    protected $_name = [
        'seconds' => 'seconds',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->seconds) {
            $res['seconds'] = $this->seconds;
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
        if (isset($map['seconds'])) {
            $model->seconds = $map['seconds'];
        }

        return $model;
    }
}
