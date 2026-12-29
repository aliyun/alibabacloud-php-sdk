<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ecs\V20140526\Models\DescribeInstancesResponseBody\instances\instance;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ecs\V20140526\Models\DescribeInstancesResponseBody\instances\instance\cpuOptions\allowedCpuPlatforms;

class cpuOptions extends Model
{
    /**
     * @var allowedCpuPlatforms
     */
    public $allowedCpuPlatforms;

    /**
     * @var int
     */
    public $coreCount;

    /**
     * @var string
     */
    public $cpuPlatform;

    /**
     * @var bool
     */
    public $enableVISST;

    /**
     * @var bool
     */
    public $enableVRDT;

    /**
     * @var string
     */
    public $nestedVirtualization;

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
     * @var string
     */
    public $turboMode;
    protected $_name = [
        'allowedCpuPlatforms' => 'AllowedCpuPlatforms',
        'coreCount' => 'CoreCount',
        'cpuPlatform' => 'CpuPlatform',
        'enableVISST' => 'EnableVISST',
        'enableVRDT' => 'EnableVRDT',
        'nestedVirtualization' => 'NestedVirtualization',
        'numa' => 'Numa',
        'threadsPerCore' => 'ThreadsPerCore',
        'topologyType' => 'TopologyType',
        'turboMode' => 'TurboMode',
    ];

    public function validate()
    {
        if (null !== $this->allowedCpuPlatforms) {
            $this->allowedCpuPlatforms->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowedCpuPlatforms) {
            $res['AllowedCpuPlatforms'] = null !== $this->allowedCpuPlatforms ? $this->allowedCpuPlatforms->toArray($noStream) : $this->allowedCpuPlatforms;
        }

        if (null !== $this->coreCount) {
            $res['CoreCount'] = $this->coreCount;
        }

        if (null !== $this->cpuPlatform) {
            $res['CpuPlatform'] = $this->cpuPlatform;
        }

        if (null !== $this->enableVISST) {
            $res['EnableVISST'] = $this->enableVISST;
        }

        if (null !== $this->enableVRDT) {
            $res['EnableVRDT'] = $this->enableVRDT;
        }

        if (null !== $this->nestedVirtualization) {
            $res['NestedVirtualization'] = $this->nestedVirtualization;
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

        if (null !== $this->turboMode) {
            $res['TurboMode'] = $this->turboMode;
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
        if (isset($map['AllowedCpuPlatforms'])) {
            $model->allowedCpuPlatforms = allowedCpuPlatforms::fromMap($map['AllowedCpuPlatforms']);
        }

        if (isset($map['CoreCount'])) {
            $model->coreCount = $map['CoreCount'];
        }

        if (isset($map['CpuPlatform'])) {
            $model->cpuPlatform = $map['CpuPlatform'];
        }

        if (isset($map['EnableVISST'])) {
            $model->enableVISST = $map['EnableVISST'];
        }

        if (isset($map['EnableVRDT'])) {
            $model->enableVRDT = $map['EnableVRDT'];
        }

        if (isset($map['NestedVirtualization'])) {
            $model->nestedVirtualization = $map['NestedVirtualization'];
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

        if (isset($map['TurboMode'])) {
            $model->turboMode = $map['TurboMode'];
        }

        return $model;
    }
}
