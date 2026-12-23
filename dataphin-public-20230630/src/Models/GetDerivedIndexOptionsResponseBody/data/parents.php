<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexOptionsResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexOptionsResponseBody\data\parents\bizConditions;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexOptionsResponseBody\data\parents\dimensions;

class parents extends Model
{
    /**
     * @var int
     */
    public $atomicIndexId;

    /**
     * @var bizConditions[]
     */
    public $bizConditions;

    /**
     * @var dimensions[]
     */
    public $dimensions;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $name;
    protected $_name = [
        'atomicIndexId' => 'AtomicIndexId',
        'bizConditions' => 'BizConditions',
        'dimensions' => 'Dimensions',
        'displayName' => 'DisplayName',
        'name' => 'Name',
    ];

    public function validate()
    {
        if (\is_array($this->bizConditions)) {
            Model::validateArray($this->bizConditions);
        }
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

        if (null !== $this->bizConditions) {
            if (\is_array($this->bizConditions)) {
                $res['BizConditions'] = [];
                $n1 = 0;
                foreach ($this->bizConditions as $item1) {
                    $res['BizConditions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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

        if (null !== $this->displayName) {
            $res['DisplayName'] = $this->displayName;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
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

        if (isset($map['BizConditions'])) {
            if (!empty($map['BizConditions'])) {
                $model->bizConditions = [];
                $n1 = 0;
                foreach ($map['BizConditions'] as $item1) {
                    $model->bizConditions[$n1] = bizConditions::fromMap($item1);
                    ++$n1;
                }
            }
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

        if (isset($map['DisplayName'])) {
            $model->displayName = $map['DisplayName'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        return $model;
    }
}
