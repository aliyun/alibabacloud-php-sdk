<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ModelStudio\V20260210\Models\InitTelemetryStoreInstanceResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ModelStudio\V20260210\Models\InitTelemetryStoreInstanceResponseBody\data\instanceInfo;

class data extends Model
{
    /**
     * @var instanceInfo
     */
    public $instanceInfo;

    /**
     * @var string
     */
    public $instanceStatus;

    /**
     * @var bool
     */
    public $serviceOpenStatus;
    protected $_name = [
        'instanceInfo' => 'instanceInfo',
        'instanceStatus' => 'instanceStatus',
        'serviceOpenStatus' => 'serviceOpenStatus',
    ];

    public function validate()
    {
        if (null !== $this->instanceInfo) {
            $this->instanceInfo->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->instanceInfo) {
            $res['instanceInfo'] = null !== $this->instanceInfo ? $this->instanceInfo->toArray($noStream) : $this->instanceInfo;
        }

        if (null !== $this->instanceStatus) {
            $res['instanceStatus'] = $this->instanceStatus;
        }

        if (null !== $this->serviceOpenStatus) {
            $res['serviceOpenStatus'] = $this->serviceOpenStatus;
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
        if (isset($map['instanceInfo'])) {
            $model->instanceInfo = instanceInfo::fromMap($map['instanceInfo']);
        }

        if (isset($map['instanceStatus'])) {
            $model->instanceStatus = $map['instanceStatus'];
        }

        if (isset($map['serviceOpenStatus'])) {
            $model->serviceOpenStatus = $map['serviceOpenStatus'];
        }

        return $model;
    }
}
