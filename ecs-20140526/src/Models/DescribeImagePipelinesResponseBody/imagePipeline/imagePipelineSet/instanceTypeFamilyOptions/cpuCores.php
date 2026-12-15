<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecs\V20140526\Models\DescribeImagePipelinesResponseBody\imagePipeline\imagePipelineSet\instanceTypeFamilyOptions;

use AlibabaCloud\Dara\Model;

class cpuCores extends Model
{
    /**
     * @var int[]
     */
    public $cpuCore;
    protected $_name = [
        'cpuCore' => 'CpuCore',
    ];

    public function validate()
    {
        if (\is_array($this->cpuCore)) {
            Model::validateArray($this->cpuCore);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cpuCore) {
            if (\is_array($this->cpuCore)) {
                $res['CpuCore'] = [];
                $n1 = 0;
                foreach ($this->cpuCore as $item1) {
                    $res['CpuCore'][$n1] = $item1;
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
        if (isset($map['CpuCore'])) {
            if (!empty($map['CpuCore'])) {
                $model->cpuCore = [];
                $n1 = 0;
                foreach ($map['CpuCore'] as $item1) {
                    $model->cpuCore[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
