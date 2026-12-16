<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Clickhouse\V20230522\Models;

use AlibabaCloud\Dara\Model;

class ModifyLangfuseLoginSettingsRequest extends Model
{
    /**
     * @var string
     */
    public $DBInstanceId;

    /**
     * @var bool
     */
    public $disableSignup;

    /**
     * @var bool
     */
    public $disableUsernamePassword;

    /**
     * @var string
     */
    public $loginEndpointType;

    /**
     * @var string
     */
    public $regionId;
    protected $_name = [
        'DBInstanceId' => 'DBInstanceId',
        'disableSignup' => 'DisableSignup',
        'disableUsernamePassword' => 'DisableUsernamePassword',
        'loginEndpointType' => 'LoginEndpointType',
        'regionId' => 'RegionId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->DBInstanceId) {
            $res['DBInstanceId'] = $this->DBInstanceId;
        }

        if (null !== $this->disableSignup) {
            $res['DisableSignup'] = $this->disableSignup;
        }

        if (null !== $this->disableUsernamePassword) {
            $res['DisableUsernamePassword'] = $this->disableUsernamePassword;
        }

        if (null !== $this->loginEndpointType) {
            $res['LoginEndpointType'] = $this->loginEndpointType;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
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
        if (isset($map['DBInstanceId'])) {
            $model->DBInstanceId = $map['DBInstanceId'];
        }

        if (isset($map['DisableSignup'])) {
            $model->disableSignup = $map['DisableSignup'];
        }

        if (isset($map['DisableUsernamePassword'])) {
            $model->disableUsernamePassword = $map['DisableUsernamePassword'];
        }

        if (isset($map['LoginEndpointType'])) {
            $model->loginEndpointType = $map['LoginEndpointType'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        return $model;
    }
}
