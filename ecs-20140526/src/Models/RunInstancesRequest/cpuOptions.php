<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecs\V20140526\Models\RunInstancesRequest;

use AlibabaCloud\Dara\Model;

class cpuOptions extends Model
{
    /**
     * @var int
     */
    public $core;

    /**
     * @var string
     */
    public $numa;

    /**
     * @var int
     */
    public $threadsPerCore;

    /**
     * @var string
     */
    public $topologyType;

    /**
     * @var string[]
     */
    public $allowedCpuPlatforms;

    /**
     * @var string
     */
    public $nestedVirtualization;
    protected $_name = [
        'core' => 'Core',
        'numa' => 'Numa',
        'threadsPerCore' => 'ThreadsPerCore',
        'topologyType' => 'TopologyType',
        'allowedCpuPlatforms' => 'AllowedCpuPlatforms',
        'nestedVirtualization' => 'NestedVirtualization',
    ];

    public function validate()
    {
        if (\is_array($this->allowedCpuPlatforms)) {
            Model::validateArray($this->allowedCpuPlatforms);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->core) {
            $res['Core'] = $this->core;
        }

        if (null !== $this->numa) {
            $res['Numa'] = $this->numa;
        }

        if (null !== $this->threadsPerCore) {
            $res['ThreadsPerCore'] = $this->threadsPerCore;
        }

        if (null !== $this->topologyType) {
            $res['TopologyType'] = $this->topologyType;
        }

        if (null !== $this->allowedCpuPlatforms) {
            if (\is_array($this->allowedCpuPlatforms)) {
                $res['AllowedCpuPlatforms'] = [];
                $n1 = 0;
                foreach ($this->allowedCpuPlatforms as $item1) {
                    $res['AllowedCpuPlatforms'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->nestedVirtualization) {
            $res['NestedVirtualization'] = $this->nestedVirtualization;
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
        if (isset($map['Core'])) {
            $model->core = $map['Core'];
        }

        if (isset($map['Numa'])) {
            $model->numa = $map['Numa'];
        }

        if (isset($map['ThreadsPerCore'])) {
            $model->threadsPerCore = $map['ThreadsPerCore'];
        }

        if (isset($map['TopologyType'])) {
            $model->topologyType = $map['TopologyType'];
        }

        if (isset($map['AllowedCpuPlatforms'])) {
            if (!empty($map['AllowedCpuPlatforms'])) {
                $model->allowedCpuPlatforms = [];
                $n1 = 0;
                foreach ($map['AllowedCpuPlatforms'] as $item1) {
                    $model->allowedCpuPlatforms[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['NestedVirtualization'])) {
            $model->nestedVirtualization = $map['NestedVirtualization'];
        }

        return $model;
    }
}
