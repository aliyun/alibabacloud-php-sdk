<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Kvcachestore\V20260617\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Kvcachestore\V20260617\Models\GetPoolResponseBody\pool;

class GetPoolResponseBody extends Model
{
    /**
     * @var pool
     */
    public $pool;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'pool' => 'Pool',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->pool) {
            $this->pool->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->pool) {
            $res['Pool'] = null !== $this->pool ? $this->pool->toArray($noStream) : $this->pool;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['Pool'])) {
            $model->pool = pool::fromMap($map['Pool']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
