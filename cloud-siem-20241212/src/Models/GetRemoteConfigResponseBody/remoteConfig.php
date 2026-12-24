<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models\GetRemoteConfigResponseBody;

use AlibabaCloud\Dara\Model;

class remoteConfig extends Model
{
    /**
     * @var string
     */
    public $remoteConfigParameter;

    /**
     * @var string
     */
    public $remoteConfigResult;

    /**
     * @var string
     */
    public $remoteConfigType;
    protected $_name = [
        'remoteConfigParameter' => 'RemoteConfigParameter',
        'remoteConfigResult' => 'RemoteConfigResult',
        'remoteConfigType' => 'RemoteConfigType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->remoteConfigParameter) {
            $res['RemoteConfigParameter'] = $this->remoteConfigParameter;
        }

        if (null !== $this->remoteConfigResult) {
            $res['RemoteConfigResult'] = $this->remoteConfigResult;
        }

        if (null !== $this->remoteConfigType) {
            $res['RemoteConfigType'] = $this->remoteConfigType;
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
        if (isset($map['RemoteConfigParameter'])) {
            $model->remoteConfigParameter = $map['RemoteConfigParameter'];
        }

        if (isset($map['RemoteConfigResult'])) {
            $model->remoteConfigResult = $map['RemoteConfigResult'];
        }

        if (isset($map['RemoteConfigType'])) {
            $model->remoteConfigType = $map['RemoteConfigType'];
        }

        return $model;
    }
}
