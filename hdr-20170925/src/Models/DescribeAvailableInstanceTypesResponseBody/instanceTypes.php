<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeAvailableInstanceTypesResponseBody;

use AlibabaCloud\Dara\Model;

class instanceTypes extends Model
{
    /**
     * @var string[]
     */
    public $instanceType;
    protected $_name = [
        'instanceType' => 'instanceType',
    ];

    public function validate()
    {
        if (\is_array($this->instanceType)) {
            Model::validateArray($this->instanceType);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->instanceType) {
            if (\is_array($this->instanceType)) {
                $res['instanceType'] = [];
                $n1 = 0;
                foreach ($this->instanceType as $item1) {
                    $res['instanceType'][$n1] = $item1;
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
        if (isset($map['instanceType'])) {
            if (!empty($map['instanceType'])) {
                $model->instanceType = [];
                $n1 = 0;
                foreach ($map['instanceType'] as $item1) {
                    $model->instanceType[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
