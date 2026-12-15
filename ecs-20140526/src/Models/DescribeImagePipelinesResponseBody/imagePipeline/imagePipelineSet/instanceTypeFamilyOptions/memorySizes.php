<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecs\V20140526\Models\DescribeImagePipelinesResponseBody\imagePipeline\imagePipelineSet\instanceTypeFamilyOptions;

use AlibabaCloud\Dara\Model;

class memorySizes extends Model
{
    /**
     * @var float[]
     */
    public $memorySize;
    protected $_name = [
        'memorySize' => 'MemorySize',
    ];

    public function validate()
    {
        if (\is_array($this->memorySize)) {
            Model::validateArray($this->memorySize);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->memorySize) {
            if (\is_array($this->memorySize)) {
                $res['MemorySize'] = [];
                $n1 = 0;
                foreach ($this->memorySize as $item1) {
                    $res['MemorySize'][$n1] = $item1;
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
        if (isset($map['MemorySize'])) {
            if (!empty($map['MemorySize'])) {
                $model->memorySize = [];
                $n1 = 0;
                foreach ($map['MemorySize'] as $item1) {
                    $model->memorySize[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
