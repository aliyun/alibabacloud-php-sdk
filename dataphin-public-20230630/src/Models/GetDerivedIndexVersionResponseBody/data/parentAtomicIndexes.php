<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexVersionResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexVersionResponseBody\data\parentAtomicIndexes\dimPaths;

class parentAtomicIndexes extends Model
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
     * @var dimPaths[]
     */
    public $dimPaths;
    protected $_name = [
        'atomicIndexId' => 'AtomicIndexId',
        'bizConditionId' => 'BizConditionId',
        'dimPaths' => 'DimPaths',
    ];

    public function validate()
    {
        if (\is_array($this->dimPaths)) {
            Model::validateArray($this->dimPaths);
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

        if (null !== $this->dimPaths) {
            if (\is_array($this->dimPaths)) {
                $res['DimPaths'] = [];
                $n1 = 0;
                foreach ($this->dimPaths as $item1) {
                    $res['DimPaths'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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

        if (isset($map['DimPaths'])) {
            if (!empty($map['DimPaths'])) {
                $model->dimPaths = [];
                $n1 = 0;
                foreach ($map['DimPaths'] as $item1) {
                    $model->dimPaths[$n1] = dimPaths::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
