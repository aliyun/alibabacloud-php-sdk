<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecd\V20200930\Models;

use AlibabaCloud\Dara\Model;

class UpdatePeripheralDriverSwitchStatusRequest extends Model
{
    /**
     * @var string
     */
    public $driverOwnerType;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'driverOwnerType' => 'DriverOwnerType',
        'status' => 'Status',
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

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
