<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models;

use AlibabaCloud\Dara\Model;

class UpdateGlobalConfigRequest extends Model
{
    /**
     * @var string
     */
    public $globalConfigName;

    /**
     * @var string
     */
    public $globalConfigValue;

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
    public $roleFor;
    protected $_name = [
        'globalConfigName' => 'GlobalConfigName',
        'globalConfigValue' => 'GlobalConfigValue',
        'lang' => 'Lang',
        'regionId' => 'RegionId',
        'roleFor' => 'RoleFor',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->globalConfigName) {
            $res['GlobalConfigName'] = $this->globalConfigName;
        }

        if (null !== $this->globalConfigValue) {
            $res['GlobalConfigValue'] = $this->globalConfigValue;
        }

        if (null !== $this->lang) {
            $res['Lang'] = $this->lang;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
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
        if (isset($map['GlobalConfigName'])) {
            $model->globalConfigName = $map['GlobalConfigName'];
        }

        if (isset($map['GlobalConfigValue'])) {
            $model->globalConfigValue = $map['GlobalConfigValue'];
        }

        if (isset($map['Lang'])) {
            $model->lang = $map['Lang'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['RoleFor'])) {
            $model->roleFor = $map['RoleFor'];
        }

        return $model;
    }
}
