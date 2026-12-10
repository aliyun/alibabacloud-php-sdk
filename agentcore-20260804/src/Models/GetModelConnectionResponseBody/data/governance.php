<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\GetModelConnectionResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\GetModelConnectionResponseBody\data\governance\fallback;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\GetModelConnectionResponseBody\data\governance\retry;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\GetModelConnectionResponseBody\data\governance\timeout;

class governance extends Model
{
    /**
     * @var fallback
     */
    public $fallback;

    /**
     * @var retry
     */
    public $retry;

    /**
     * @var timeout
     */
    public $timeout;
    protected $_name = [
        'fallback' => 'fallback',
        'retry' => 'retry',
        'timeout' => 'timeout',
    ];

    public function validate()
    {
        if (null !== $this->fallback) {
            $this->fallback->validate();
        }
        if (null !== $this->retry) {
            $this->retry->validate();
        }
        if (null !== $this->timeout) {
            $this->timeout->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fallback) {
            $res['fallback'] = null !== $this->fallback ? $this->fallback->toArray($noStream) : $this->fallback;
        }

        if (null !== $this->retry) {
            $res['retry'] = null !== $this->retry ? $this->retry->toArray($noStream) : $this->retry;
        }

        if (null !== $this->timeout) {
            $res['timeout'] = null !== $this->timeout ? $this->timeout->toArray($noStream) : $this->timeout;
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
        if (isset($map['fallback'])) {
            $model->fallback = fallback::fromMap($map['fallback']);
        }

        if (isset($map['retry'])) {
            $model->retry = retry::fromMap($map['retry']);
        }

        if (isset($map['timeout'])) {
            $model->timeout = timeout::fromMap($map['timeout']);
        }

        return $model;
    }
}
