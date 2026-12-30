<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Emrserverlessspark\V20230808\Models\GetWorkspaceOperationResponseBody\operation;

class GetWorkspaceOperationResponseBody extends Model
{
    /**
     * @var operation
     */
    public $operation;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'operation' => 'operation',
        'requestId' => 'requestId',
    ];

    public function validate()
    {
        if (null !== $this->operation) {
            $this->operation->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->operation) {
            $res['operation'] = null !== $this->operation ? $this->operation->toArray($noStream) : $this->operation;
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
        if (isset($map['operation'])) {
            $model->operation = operation::fromMap($map['operation']);
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        return $model;
    }
}
