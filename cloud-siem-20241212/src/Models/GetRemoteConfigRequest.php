<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models;

use AlibabaCloud\Dara\Model;

class GetRemoteConfigRequest extends Model
{
    /**
     * @var string
     */
    public $lang;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $remoteConfigParameter;

    /**
     * @var string
     */
    public $remoteConfigType;

    /**
     * @var int
     */
    public $roleFor;
    protected $_name = [
        'lang' => 'Lang',
        'regionId' => 'RegionId',
        'remoteConfigParameter' => 'RemoteConfigParameter',
        'remoteConfigType' => 'RemoteConfigType',
        'roleFor' => 'RoleFor',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->lang) {
            $res['Lang'] = $this->lang;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->remoteConfigParameter) {
            $res['RemoteConfigParameter'] = $this->remoteConfigParameter;
        }

        if (null !== $this->remoteConfigType) {
            $res['RemoteConfigType'] = $this->remoteConfigType;
        }

        if (null !== $this->roleFor) {
            $res['RoleFor'] = $this->roleFor;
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
        if (isset($map['Lang'])) {
            $model->lang = $map['Lang'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['RemoteConfigParameter'])) {
            $model->remoteConfigParameter = $map['RemoteConfigParameter'];
        }

        if (isset($map['RemoteConfigType'])) {
            $model->remoteConfigType = $map['RemoteConfigType'];
        }

        if (isset($map['RoleFor'])) {
            $model->roleFor = $map['RoleFor'];
        }

        return $model;
    }
}
