<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateDerivedIndexRequest\command;

use AlibabaCloud\Dara\Model;

class parents extends Model
{
    /**
     * @var int
     */
    public $atomicIndexId;

    /**
     * @var int
     */
    public $bizConditionId;
    protected $_name = [
        'atomicIndexId' => 'AtomicIndexId',
        'bizConditionId' => 'BizConditionId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->atomicIndexId) {
            $res['AtomicIndexId'] = $this->atomicIndexId;
        }

        if (null !== $this->bizConditionId) {
            $res['BizConditionId'] = $this->bizConditionId;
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
        if (isset($map['AtomicIndexId'])) {
            $model->atomicIndexId = $map['AtomicIndexId'];
        }

        if (isset($map['BizConditionId'])) {
            $model->bizConditionId = $map['BizConditionId'];
        }

        return $model;
    }
}
