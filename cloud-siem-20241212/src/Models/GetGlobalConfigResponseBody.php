<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetGlobalConfigResponseBody\globalConfig;

class GetGlobalConfigResponseBody extends Model
{
    /**
     * @var globalConfig
     */
    public $globalConfig;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'globalConfig' => 'GlobalConfig',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->globalConfig) {
            $this->globalConfig->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->globalConfig) {
            $res['GlobalConfig'] = null !== $this->globalConfig ? $this->globalConfig->toArray($noStream) : $this->globalConfig;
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
        if (isset($map['GlobalConfig'])) {
            $model->globalConfig = globalConfig::fromMap($map['GlobalConfig']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
