<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class ModifyHybridPaidModuleSwitchRequest extends Model
{
    /**
     * @var int
     */
    public $hybridSwitch;

    /**
     * @var string
     */
    public $instanceId;
    protected $_name = [
        'hybridSwitch' => 'HybridSwitch',
        'instanceId' => 'InstanceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->hybridSwitch) {
            $res['HybridSwitch'] = $this->hybridSwitch;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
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
        if (isset($map['HybridSwitch'])) {
            $model->hybridSwitch = $map['HybridSwitch'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        return $model;
    }
}
