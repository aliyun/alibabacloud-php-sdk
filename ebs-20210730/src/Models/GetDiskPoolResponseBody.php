<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ebs\V20210730\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ebs\V20210730\Models\GetDiskPoolResponseBody\diskPool;

class GetDiskPoolResponseBody extends Model
{
    /**
     * @var diskPool
     */
    public $diskPool;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'diskPool' => 'DiskPool',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->diskPool) {
            $this->diskPool->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->diskPool) {
            $res['DiskPool'] = null !== $this->diskPool ? $this->diskPool->toArray($noStream) : $this->diskPool;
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
        if (isset($map['DiskPool'])) {
            $model->diskPool = diskPool::fromMap($map['DiskPool']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
