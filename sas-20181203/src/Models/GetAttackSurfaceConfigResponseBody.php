<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceConfigResponseBody\attackSurfaceConfig;

class GetAttackSurfaceConfigResponseBody extends Model
{
    /**
     * @var attackSurfaceConfig
     */
    public $attackSurfaceConfig;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'attackSurfaceConfig' => 'AttackSurfaceConfig',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->attackSurfaceConfig) {
            $this->attackSurfaceConfig->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attackSurfaceConfig) {
            $res['AttackSurfaceConfig'] = null !== $this->attackSurfaceConfig ? $this->attackSurfaceConfig->toArray($noStream) : $this->attackSurfaceConfig;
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
        if (isset($map['AttackSurfaceConfig'])) {
            $model->attackSurfaceConfig = attackSurfaceConfig::fromMap($map['AttackSurfaceConfig']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
