<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\IaCService\V20210806\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\IaCService\V20210806\Models\GetStackTriggerResultResponseBody\stackResult;

class GetStackTriggerResultResponseBody extends Model
{
    /**
     * @var string
     */
    public $requestId;

    /**
     * @var stackResult
     */
    public $stackResult;

    /**
     * @var string
     */
    public $triggerId;
    protected $_name = [
        'requestId' => 'requestId',
        'stackResult' => 'stackResult',
        'triggerId' => 'triggerId',
    ];

    public function validate()
    {
        if (null !== $this->stackResult) {
            $this->stackResult->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->stackResult) {
            $res['stackResult'] = null !== $this->stackResult ? $this->stackResult->toArray($noStream) : $this->stackResult;
        }

        if (null !== $this->triggerId) {
            $res['triggerId'] = $this->triggerId;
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
        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['stackResult'])) {
            $model->stackResult = stackResult::fromMap($map['stackResult']);
        }

        if (isset($map['triggerId'])) {
            $model->triggerId = $map['triggerId'];
        }

        return $model;
    }
}
