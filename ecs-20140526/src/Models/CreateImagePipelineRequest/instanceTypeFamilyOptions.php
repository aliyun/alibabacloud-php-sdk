<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecs\V20140526\Models\CreateImagePipelineRequest;

use AlibabaCloud\Dara\Model;

class instanceTypeFamilyOptions extends Model
{
    /**
     * @var int[]
     */
    public $cpuCores;

    /**
     * @var string[]
     */
    public $instanceTypeFamilies;

    /**
     * @var float[]
     */
    public $memorySizes;
    protected $_name = [
        'cpuCores' => 'CpuCores',
        'instanceTypeFamilies' => 'InstanceTypeFamilies',
        'memorySizes' => 'MemorySizes',
    ];

    public function validate()
    {
        if (\is_array($this->cpuCores)) {
            Model::validateArray($this->cpuCores);
        }
        if (\is_array($this->instanceTypeFamilies)) {
            Model::validateArray($this->instanceTypeFamilies);
        }
        if (\is_array($this->memorySizes)) {
            Model::validateArray($this->memorySizes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cpuCores) {
            if (\is_array($this->cpuCores)) {
                $res['CpuCores'] = [];
                $n1 = 0;
                foreach ($this->cpuCores as $item1) {
                    $res['CpuCores'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->instanceTypeFamilies) {
            if (\is_array($this->instanceTypeFamilies)) {
                $res['InstanceTypeFamilies'] = [];
                $n1 = 0;
                foreach ($this->instanceTypeFamilies as $item1) {
                    $res['InstanceTypeFamilies'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->memorySizes) {
            if (\is_array($this->memorySizes)) {
                $res['MemorySizes'] = [];
                $n1 = 0;
                foreach ($this->memorySizes as $item1) {
                    $res['MemorySizes'][$n1] = $item1;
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
        if (isset($map['CpuCores'])) {
            if (!empty($map['CpuCores'])) {
                $model->cpuCores = [];
                $n1 = 0;
                foreach ($map['CpuCores'] as $item1) {
                    $model->cpuCores[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['InstanceTypeFamilies'])) {
            if (!empty($map['InstanceTypeFamilies'])) {
                $model->instanceTypeFamilies = [];
                $n1 = 0;
                foreach ($map['InstanceTypeFamilies'] as $item1) {
                    $model->instanceTypeFamilies[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['MemorySizes'])) {
            if (!empty($map['MemorySizes'])) {
                $model->memorySizes = [];
                $n1 = 0;
                foreach ($map['MemorySizes'] as $item1) {
                    $model->memorySizes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
