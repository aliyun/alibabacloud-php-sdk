<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OssSddp\V20240222\Models;

use AlibabaCloud\Dara\Model;

class SddpSyncAssetsResponseBody extends Model
{
    /**
     * @var bool
     */
    public $accepted;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'accepted' => 'Accepted',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accepted) {
            $res['Accepted'] = $this->accepted;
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
        if (isset($map['Accepted'])) {
            $model->accepted = $map['Accepted'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
