<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecs\V20140526\Models\DescribeImagePipelinesResponseBody\imagePipeline\imagePipelineSet;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ecs\V20140526\Models\DescribeImagePipelinesResponseBody\imagePipeline\imagePipelineSet\instanceTypeFamilyOptions\cpuCores;
use AlibabaCloud\SDK\Ecs\V20140526\Models\DescribeImagePipelinesResponseBody\imagePipeline\imagePipelineSet\instanceTypeFamilyOptions\instanceTypeFamilies;
use AlibabaCloud\SDK\Ecs\V20140526\Models\DescribeImagePipelinesResponseBody\imagePipeline\imagePipelineSet\instanceTypeFamilyOptions\memorySizes;

class instanceTypeFamilyOptions extends Model
{
    /**
     * @var cpuCores
     */
    public $cpuCores;

    /**
     * @var instanceTypeFamilies
     */
    public $instanceTypeFamilies;

    /**
     * @var memorySizes
     */
    public $memorySizes;
    protected $_name = [
        'cpuCores' => 'CpuCores',
        'instanceTypeFamilies' => 'InstanceTypeFamilies',
        'memorySizes' => 'MemorySizes',
    ];

    public function validate()
    {
        if (null !== $this->cpuCores) {
            $this->cpuCores->validate();
        }
        if (null !== $this->instanceTypeFamilies) {
            $this->instanceTypeFamilies->validate();
        }
        if (null !== $this->memorySizes) {
            $this->memorySizes->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cpuCores) {
            $res['CpuCores'] = null !== $this->cpuCores ? $this->cpuCores->toArray($noStream) : $this->cpuCores;
        }

        if (null !== $this->instanceTypeFamilies) {
            $res['InstanceTypeFamilies'] = null !== $this->instanceTypeFamilies ? $this->instanceTypeFamilies->toArray($noStream) : $this->instanceTypeFamilies;
        }

        if (null !== $this->memorySizes) {
            $res['MemorySizes'] = null !== $this->memorySizes ? $this->memorySizes->toArray($noStream) : $this->memorySizes;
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
        if (isset($map['CpuCores'])) {
            $model->cpuCores = cpuCores::fromMap($map['CpuCores']);
        }

        if (isset($map['InstanceTypeFamilies'])) {
            $model->instanceTypeFamilies = instanceTypeFamilies::fromMap($map['InstanceTypeFamilies']);
        }

        if (isset($map['MemorySizes'])) {
            $model->memorySizes = memorySizes::fromMap($map['MemorySizes']);
        }

        return $model;
    }
}
