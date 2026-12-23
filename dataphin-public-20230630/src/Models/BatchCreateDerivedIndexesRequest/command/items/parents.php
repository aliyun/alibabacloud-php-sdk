<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\BatchCreateDerivedIndexesRequest\command\items;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\BatchCreateDerivedIndexesRequest\command\items\parents\dimensions;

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

    /**
     * @var dimensions[]
     */
    public $dimensions;
    protected $_name = [
        'atomicIndexId' => 'AtomicIndexId',
        'bizConditionId' => 'BizConditionId',
        'dimensions' => 'Dimensions',
    ];

    public function validate()
    {
        if (\is_array($this->dimensions)) {
            Model::validateArray($this->dimensions);
        }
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

        if (null !== $this->dimensions) {
            if (\is_array($this->dimensions)) {
                $res['Dimensions'] = [];
                $n1 = 0;
                foreach ($this->dimensions as $item1) {
                    $res['Dimensions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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

        if (isset($map['Dimensions'])) {
            if (!empty($map['Dimensions'])) {
                $model->dimensions = [];
                $n1 = 0;
                foreach ($map['Dimensions'] as $item1) {
                    $model->dimensions[$n1] = dimensions::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
