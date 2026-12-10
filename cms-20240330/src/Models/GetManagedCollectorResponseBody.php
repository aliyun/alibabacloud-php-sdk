<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\GetManagedCollectorResponseBody\collector;

class GetManagedCollectorResponseBody extends Model
{
    /**
     * @var collector
     */
    public $collector;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'collector' => 'collector',
        'requestId' => 'requestId',
    ];

    public function validate()
    {
        if (null !== $this->collector) {
            $this->collector->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->collector) {
            $res['collector'] = null !== $this->collector ? $this->collector->toArray($noStream) : $this->collector;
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
        if (isset($map['collector'])) {
            $model->collector = collector::fromMap($map['collector']);
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        return $model;
    }
}
