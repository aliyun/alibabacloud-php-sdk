<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecd\V20200930\Models;

use AlibabaCloud\Dara\Model;

class GetPeripheralDriverSwitchStatusRequest extends Model
{
    /**
     * @var string
     */
    public $driverOwnerType;
    protected $_name = [
        'driverOwnerType' => 'DriverOwnerType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->driverOwnerType) {
            $res['DriverOwnerType'] = $this->driverOwnerType;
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
        if (isset($map['DriverOwnerType'])) {
            $model->driverOwnerType = $map['DriverOwnerType'];
        }

        return $model;
    }
}
