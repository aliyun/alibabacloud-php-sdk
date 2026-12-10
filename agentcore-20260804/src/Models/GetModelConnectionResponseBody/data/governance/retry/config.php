<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\GetModelConnectionResponseBody\data\governance\retry;

use AlibabaCloud\Dara\Model;

class config extends Model
{
    /**
     * @var int
     */
    public $maxRetries;
    protected $_name = [
        'maxRetries' => 'maxRetries',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->maxRetries) {
            $res['maxRetries'] = $this->maxRetries;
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
        if (isset($map['maxRetries'])) {
            $model->maxRetries = $map['maxRetries'];
        }

        return $model;
    }
}
