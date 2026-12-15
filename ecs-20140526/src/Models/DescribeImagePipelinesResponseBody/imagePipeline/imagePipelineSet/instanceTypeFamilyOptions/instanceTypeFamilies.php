<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecs\V20140526\Models\DescribeImagePipelinesResponseBody\imagePipeline\imagePipelineSet\instanceTypeFamilyOptions;

use AlibabaCloud\Dara\Model;

class instanceTypeFamilies extends Model
{
    /**
     * @var string[]
     */
    public $instanceTypeFamily;
    protected $_name = [
        'instanceTypeFamily' => 'InstanceTypeFamily',
    ];

    public function validate()
    {
        if (\is_array($this->instanceTypeFamily)) {
            Model::validateArray($this->instanceTypeFamily);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->instanceTypeFamily) {
            if (\is_array($this->instanceTypeFamily)) {
                $res['InstanceTypeFamily'] = [];
                $n1 = 0;
                foreach ($this->instanceTypeFamily as $item1) {
                    $res['InstanceTypeFamily'][$n1] = $item1;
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
        if (isset($map['InstanceTypeFamily'])) {
            if (!empty($map['InstanceTypeFamily'])) {
                $model->instanceTypeFamily = [];
                $n1 = 0;
                foreach ($map['InstanceTypeFamily'] as $item1) {
                    $model->instanceTypeFamily[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
