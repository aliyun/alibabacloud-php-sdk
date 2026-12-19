<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\PaiStudio\V20220112\Models;

use AlibabaCloud\Dara\Model;

class QuotaConfig extends Model
{
    /**
     * @var ACS
     */
    public $ACS;

    /**
     * @var string
     */
    public $clusterId;

    /**
     * @var string
     */
    public $controlPlaneClusterId;

    /**
     * @var string
     */
    public $defaultGPUDriver;

    /**
     * @var bool
     */
    public $enableGPUShare;

    /**
     * @var bool
     */
    public $enablePreemptSubquotaWorkloads;

    /**
     * @var bool
     */
    public $enableSelfQuotaPreemption;

    /**
     * @var bool
     */
    public $enableSubQuotaPreemption;

    /**
     * @var EniCacheConfig
     */
    public $eniCacheConfig;

    /**
     * @var bool
     */
    public $isEncryptedResource;

    /**
     * @var string[]
     */
    public $nodeBindingModes;

    /**
     * @var NonBlockingScheduleConfig
     */
    public $nonBlockingScheduleConfig;

    /**
     * @var OversoldUsageConfig
     */
    public $oversoldUsageConfig;

    /**
     * @var WorkspaceSpecs[]
     */
    public $resourceSpecs;

    /**
     * @var SandboxCacheConfig
     */
    public $sandboxCacheConfig;

    /**
     * @var SelfQuotaPreemptionConfig
     */
    public $selfQuotaPreemptionConfig;

    /**
     * @var SubQuotaPreemptionConfig
     */
    public $subQuotaPreemptionConfig;

    /**
     * @var string[]
     */
    public $supportGPUDrivers;

    /**
     * @var bool
     */
    public $supportRDMA;

    /**
     * @var string
     */
    public $useCase;

    /**
     * @var UserVpc
     */
    public $userVpc;

    /**
     * @var string[]
     */
    public $workloadTypes;
    protected $_name = [
        'ACS' => 'ACS',
        'clusterId' => 'ClusterId',
        'controlPlaneClusterId' => 'ControlPlaneClusterId',
        'defaultGPUDriver' => 'DefaultGPUDriver',
        'enableGPUShare' => 'EnableGPUShare',
        'enablePreemptSubquotaWorkloads' => 'EnablePreemptSubquotaWorkloads',
        'enableSelfQuotaPreemption' => 'EnableSelfQuotaPreemption',
        'enableSubQuotaPreemption' => 'EnableSubQuotaPreemption',
        'eniCacheConfig' => 'EniCacheConfig',
        'isEncryptedResource' => 'IsEncryptedResource',
        'nodeBindingModes' => 'NodeBindingModes',
        'nonBlockingScheduleConfig' => 'NonBlockingScheduleConfig',
        'oversoldUsageConfig' => 'OversoldUsageConfig',
        'resourceSpecs' => 'ResourceSpecs',
        'sandboxCacheConfig' => 'SandboxCacheConfig',
        'selfQuotaPreemptionConfig' => 'SelfQuotaPreemptionConfig',
        'subQuotaPreemptionConfig' => 'SubQuotaPreemptionConfig',
        'supportGPUDrivers' => 'SupportGPUDrivers',
        'supportRDMA' => 'SupportRDMA',
        'useCase' => 'UseCase',
        'userVpc' => 'UserVpc',
        'workloadTypes' => 'WorkloadTypes',
    ];

    public function validate()
    {
        if (null !== $this->ACS) {
            $this->ACS->validate();
        }
        if (null !== $this->eniCacheConfig) {
            $this->eniCacheConfig->validate();
        }
        if (\is_array($this->nodeBindingModes)) {
            Model::validateArray($this->nodeBindingModes);
        }
        if (null !== $this->nonBlockingScheduleConfig) {
            $this->nonBlockingScheduleConfig->validate();
        }
        if (null !== $this->oversoldUsageConfig) {
            $this->oversoldUsageConfig->validate();
        }
        if (\is_array($this->resourceSpecs)) {
            Model::validateArray($this->resourceSpecs);
        }
        if (null !== $this->sandboxCacheConfig) {
            $this->sandboxCacheConfig->validate();
        }
        if (null !== $this->selfQuotaPreemptionConfig) {
            $this->selfQuotaPreemptionConfig->validate();
        }
        if (null !== $this->subQuotaPreemptionConfig) {
            $this->subQuotaPreemptionConfig->validate();
        }
        if (\is_array($this->supportGPUDrivers)) {
            Model::validateArray($this->supportGPUDrivers);
        }
        if (null !== $this->userVpc) {
            $this->userVpc->validate();
        }
        if (\is_array($this->workloadTypes)) {
            Model::validateArray($this->workloadTypes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->ACS) {
            $res['ACS'] = null !== $this->ACS ? $this->ACS->toArray($noStream) : $this->ACS;
        }

        if (null !== $this->clusterId) {
            $res['ClusterId'] = $this->clusterId;
        }

        if (null !== $this->controlPlaneClusterId) {
            $res['ControlPlaneClusterId'] = $this->controlPlaneClusterId;
        }

        if (null !== $this->defaultGPUDriver) {
            $res['DefaultGPUDriver'] = $this->defaultGPUDriver;
        }

        if (null !== $this->enableGPUShare) {
            $res['EnableGPUShare'] = $this->enableGPUShare;
        }

        if (null !== $this->enablePreemptSubquotaWorkloads) {
            $res['EnablePreemptSubquotaWorkloads'] = $this->enablePreemptSubquotaWorkloads;
        }

        if (null !== $this->enableSelfQuotaPreemption) {
            $res['EnableSelfQuotaPreemption'] = $this->enableSelfQuotaPreemption;
        }

        if (null !== $this->enableSubQuotaPreemption) {
            $res['EnableSubQuotaPreemption'] = $this->enableSubQuotaPreemption;
        }

        if (null !== $this->eniCacheConfig) {
            $res['EniCacheConfig'] = null !== $this->eniCacheConfig ? $this->eniCacheConfig->toArray($noStream) : $this->eniCacheConfig;
        }

        if (null !== $this->isEncryptedResource) {
            $res['IsEncryptedResource'] = $this->isEncryptedResource;
        }

        if (null !== $this->nodeBindingModes) {
            if (\is_array($this->nodeBindingModes)) {
                $res['NodeBindingModes'] = [];
                $n1 = 0;
                foreach ($this->nodeBindingModes as $item1) {
                    $res['NodeBindingModes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->nonBlockingScheduleConfig) {
            $res['NonBlockingScheduleConfig'] = null !== $this->nonBlockingScheduleConfig ? $this->nonBlockingScheduleConfig->toArray($noStream) : $this->nonBlockingScheduleConfig;
        }

        if (null !== $this->oversoldUsageConfig) {
            $res['OversoldUsageConfig'] = null !== $this->oversoldUsageConfig ? $this->oversoldUsageConfig->toArray($noStream) : $this->oversoldUsageConfig;
        }

        if (null !== $this->resourceSpecs) {
            if (\is_array($this->resourceSpecs)) {
                $res['ResourceSpecs'] = [];
                $n1 = 0;
                foreach ($this->resourceSpecs as $item1) {
                    $res['ResourceSpecs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->sandboxCacheConfig) {
            $res['SandboxCacheConfig'] = null !== $this->sandboxCacheConfig ? $this->sandboxCacheConfig->toArray($noStream) : $this->sandboxCacheConfig;
        }

        if (null !== $this->selfQuotaPreemptionConfig) {
            $res['SelfQuotaPreemptionConfig'] = null !== $this->selfQuotaPreemptionConfig ? $this->selfQuotaPreemptionConfig->toArray($noStream) : $this->selfQuotaPreemptionConfig;
        }

        if (null !== $this->subQuotaPreemptionConfig) {
            $res['SubQuotaPreemptionConfig'] = null !== $this->subQuotaPreemptionConfig ? $this->subQuotaPreemptionConfig->toArray($noStream) : $this->subQuotaPreemptionConfig;
        }

        if (null !== $this->supportGPUDrivers) {
            if (\is_array($this->supportGPUDrivers)) {
                $res['SupportGPUDrivers'] = [];
                $n1 = 0;
                foreach ($this->supportGPUDrivers as $item1) {
                    $res['SupportGPUDrivers'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->supportRDMA) {
            $res['SupportRDMA'] = $this->supportRDMA;
        }

        if (null !== $this->useCase) {
            $res['UseCase'] = $this->useCase;
        }

        if (null !== $this->userVpc) {
            $res['UserVpc'] = null !== $this->userVpc ? $this->userVpc->toArray($noStream) : $this->userVpc;
        }

        if (null !== $this->workloadTypes) {
            if (\is_array($this->workloadTypes)) {
                $res['WorkloadTypes'] = [];
                $n1 = 0;
                foreach ($this->workloadTypes as $item1) {
                    $res['WorkloadTypes'][$n1] = $item1;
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
        if (isset($map['ACS'])) {
            $model->ACS = ACS::fromMap($map['ACS']);
        }

        if (isset($map['ClusterId'])) {
            $model->clusterId = $map['ClusterId'];
        }

        if (isset($map['ControlPlaneClusterId'])) {
            $model->controlPlaneClusterId = $map['ControlPlaneClusterId'];
        }

        if (isset($map['DefaultGPUDriver'])) {
            $model->defaultGPUDriver = $map['DefaultGPUDriver'];
        }

        if (isset($map['EnableGPUShare'])) {
            $model->enableGPUShare = $map['EnableGPUShare'];
        }

        if (isset($map['EnablePreemptSubquotaWorkloads'])) {
            $model->enablePreemptSubquotaWorkloads = $map['EnablePreemptSubquotaWorkloads'];
        }

        if (isset($map['EnableSelfQuotaPreemption'])) {
            $model->enableSelfQuotaPreemption = $map['EnableSelfQuotaPreemption'];
        }

        if (isset($map['EnableSubQuotaPreemption'])) {
            $model->enableSubQuotaPreemption = $map['EnableSubQuotaPreemption'];
        }

        if (isset($map['EniCacheConfig'])) {
            $model->eniCacheConfig = EniCacheConfig::fromMap($map['EniCacheConfig']);
        }

        if (isset($map['IsEncryptedResource'])) {
            $model->isEncryptedResource = $map['IsEncryptedResource'];
        }

        if (isset($map['NodeBindingModes'])) {
            if (!empty($map['NodeBindingModes'])) {
                $model->nodeBindingModes = [];
                $n1 = 0;
                foreach ($map['NodeBindingModes'] as $item1) {
                    $model->nodeBindingModes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['NonBlockingScheduleConfig'])) {
            $model->nonBlockingScheduleConfig = NonBlockingScheduleConfig::fromMap($map['NonBlockingScheduleConfig']);
        }

        if (isset($map['OversoldUsageConfig'])) {
            $model->oversoldUsageConfig = OversoldUsageConfig::fromMap($map['OversoldUsageConfig']);
        }

        if (isset($map['ResourceSpecs'])) {
            if (!empty($map['ResourceSpecs'])) {
                $model->resourceSpecs = [];
                $n1 = 0;
                foreach ($map['ResourceSpecs'] as $item1) {
                    $model->resourceSpecs[$n1] = WorkspaceSpecs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['SandboxCacheConfig'])) {
            $model->sandboxCacheConfig = SandboxCacheConfig::fromMap($map['SandboxCacheConfig']);
        }

        if (isset($map['SelfQuotaPreemptionConfig'])) {
            $model->selfQuotaPreemptionConfig = SelfQuotaPreemptionConfig::fromMap($map['SelfQuotaPreemptionConfig']);
        }

        if (isset($map['SubQuotaPreemptionConfig'])) {
            $model->subQuotaPreemptionConfig = SubQuotaPreemptionConfig::fromMap($map['SubQuotaPreemptionConfig']);
        }

        if (isset($map['SupportGPUDrivers'])) {
            if (!empty($map['SupportGPUDrivers'])) {
                $model->supportGPUDrivers = [];
                $n1 = 0;
                foreach ($map['SupportGPUDrivers'] as $item1) {
                    $model->supportGPUDrivers[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SupportRDMA'])) {
            $model->supportRDMA = $map['SupportRDMA'];
        }

        if (isset($map['UseCase'])) {
            $model->useCase = $map['UseCase'];
        }

        if (isset($map['UserVpc'])) {
            $model->userVpc = UserVpc::fromMap($map['UserVpc']);
        }

        if (isset($map['WorkloadTypes'])) {
            if (!empty($map['WorkloadTypes'])) {
                $model->workloadTypes = [];
                $n1 = 0;
                foreach ($map['WorkloadTypes'] as $item1) {
                    $model->workloadTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
