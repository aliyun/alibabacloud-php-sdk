<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Paidlc\V20201203\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Paidlc\V20201203\Models\JobSettings\perfTracker;

class JobSettings extends Model
{
    /**
     * @var mixed[]
     */
    public $advancedSettings;

    /**
     * @var bool
     */
    public $allocateAllRDMADevices;

    /**
     * @var bool
     */
    public $allowUnschedulableNodes;

    /**
     * @var string
     */
    public $businessUserId;

    /**
     * @var string
     */
    public $caller;

    /**
     * @var UserVpc[]
     */
    public $crossAccountVpcs;

    /**
     * @var DataJuicerConfig
     */
    public $dataJuicerConfig;

    /**
     * @var bool
     */
    public $disableEcsStockCheck;

    /**
     * @var string
     */
    public $driver;

    /**
     * @var int
     */
    public $elasticSpotJobMaxRestartTimes;

    /**
     * @var bool
     */
    public $enableCPUAffinity;

    /**
     * @var bool
     */
    public $enableDSWDev;

    /**
     * @var bool
     */
    public $enableErrorMonitoringInAIMaster;

    /**
     * @var bool
     */
    public $enableIntraJobSSH;

    /**
     * @var bool
     */
    public $enableOssAppend;

    /**
     * @var bool
     */
    public $enableRDMA;

    /**
     * @var bool
     */
    public $enableSanityCheck;

    /**
     * @var bool
     */
    public $enableTideResource;

    /**
     * @var string
     */
    public $errorMonitoringArgs;

    /**
     * @var int
     */
    public $jobReservedMinutes;

    /**
     * @var string
     */
    public $jobReservedPolicy;

    /**
     * @var ModelConfig
     */
    public $modelConfig;

    /**
     * @var string
     */
    public $oversoldType;

    /**
     * @var perfTracker
     */
    public $perfTracker;

    /**
     * @var string
     */
    public $pipelineId;

    /**
     * @var string
     */
    public $sanityCheckArgs;

    /**
     * @var string
     */
    public $shell;

    /**
     * @var string[]
     */
    public $tags;

    /**
     * @var int
     */
    public $terminationGracePeriodSeconds;
    protected $_name = [
        'advancedSettings' => 'AdvancedSettings',
        'allocateAllRDMADevices' => 'AllocateAllRDMADevices',
        'allowUnschedulableNodes' => 'AllowUnschedulableNodes',
        'businessUserId' => 'BusinessUserId',
        'caller' => 'Caller',
        'crossAccountVpcs' => 'CrossAccountVpcs',
        'dataJuicerConfig' => 'DataJuicerConfig',
        'disableEcsStockCheck' => 'DisableEcsStockCheck',
        'driver' => 'Driver',
        'elasticSpotJobMaxRestartTimes' => 'ElasticSpotJobMaxRestartTimes',
        'enableCPUAffinity' => 'EnableCPUAffinity',
        'enableDSWDev' => 'EnableDSWDev',
        'enableErrorMonitoringInAIMaster' => 'EnableErrorMonitoringInAIMaster',
        'enableIntraJobSSH' => 'EnableIntraJobSSH',
        'enableOssAppend' => 'EnableOssAppend',
        'enableRDMA' => 'EnableRDMA',
        'enableSanityCheck' => 'EnableSanityCheck',
        'enableTideResource' => 'EnableTideResource',
        'errorMonitoringArgs' => 'ErrorMonitoringArgs',
        'jobReservedMinutes' => 'JobReservedMinutes',
        'jobReservedPolicy' => 'JobReservedPolicy',
        'modelConfig' => 'ModelConfig',
        'oversoldType' => 'OversoldType',
        'perfTracker' => 'PerfTracker',
        'pipelineId' => 'PipelineId',
        'sanityCheckArgs' => 'SanityCheckArgs',
        'shell' => 'Shell',
        'tags' => 'Tags',
        'terminationGracePeriodSeconds' => 'TerminationGracePeriodSeconds',
    ];

    public function validate()
    {
        if (\is_array($this->advancedSettings)) {
            Model::validateArray($this->advancedSettings);
        }
        if (\is_array($this->crossAccountVpcs)) {
            Model::validateArray($this->crossAccountVpcs);
        }
        if (null !== $this->dataJuicerConfig) {
            $this->dataJuicerConfig->validate();
        }
        if (null !== $this->modelConfig) {
            $this->modelConfig->validate();
        }
        if (null !== $this->perfTracker) {
            $this->perfTracker->validate();
        }
        if (\is_array($this->tags)) {
            Model::validateArray($this->tags);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->advancedSettings) {
            if (\is_array($this->advancedSettings)) {
                $res['AdvancedSettings'] = [];
                foreach ($this->advancedSettings as $key1 => $value1) {
                    $res['AdvancedSettings'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->allocateAllRDMADevices) {
            $res['AllocateAllRDMADevices'] = $this->allocateAllRDMADevices;
        }

        if (null !== $this->allowUnschedulableNodes) {
            $res['AllowUnschedulableNodes'] = $this->allowUnschedulableNodes;
        }

        if (null !== $this->businessUserId) {
            $res['BusinessUserId'] = $this->businessUserId;
        }

        if (null !== $this->caller) {
            $res['Caller'] = $this->caller;
        }

        if (null !== $this->crossAccountVpcs) {
            if (\is_array($this->crossAccountVpcs)) {
                $res['CrossAccountVpcs'] = [];
                $n1 = 0;
                foreach ($this->crossAccountVpcs as $item1) {
                    $res['CrossAccountVpcs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->dataJuicerConfig) {
            $res['DataJuicerConfig'] = null !== $this->dataJuicerConfig ? $this->dataJuicerConfig->toArray($noStream) : $this->dataJuicerConfig;
        }

        if (null !== $this->disableEcsStockCheck) {
            $res['DisableEcsStockCheck'] = $this->disableEcsStockCheck;
        }

        if (null !== $this->driver) {
            $res['Driver'] = $this->driver;
        }

        if (null !== $this->elasticSpotJobMaxRestartTimes) {
            $res['ElasticSpotJobMaxRestartTimes'] = $this->elasticSpotJobMaxRestartTimes;
        }

        if (null !== $this->enableCPUAffinity) {
            $res['EnableCPUAffinity'] = $this->enableCPUAffinity;
        }

        if (null !== $this->enableDSWDev) {
            $res['EnableDSWDev'] = $this->enableDSWDev;
        }

        if (null !== $this->enableErrorMonitoringInAIMaster) {
            $res['EnableErrorMonitoringInAIMaster'] = $this->enableErrorMonitoringInAIMaster;
        }

        if (null !== $this->enableIntraJobSSH) {
            $res['EnableIntraJobSSH'] = $this->enableIntraJobSSH;
        }

        if (null !== $this->enableOssAppend) {
            $res['EnableOssAppend'] = $this->enableOssAppend;
        }

        if (null !== $this->enableRDMA) {
            $res['EnableRDMA'] = $this->enableRDMA;
        }

        if (null !== $this->enableSanityCheck) {
            $res['EnableSanityCheck'] = $this->enableSanityCheck;
        }

        if (null !== $this->enableTideResource) {
            $res['EnableTideResource'] = $this->enableTideResource;
        }

        if (null !== $this->errorMonitoringArgs) {
            $res['ErrorMonitoringArgs'] = $this->errorMonitoringArgs;
        }

        if (null !== $this->jobReservedMinutes) {
            $res['JobReservedMinutes'] = $this->jobReservedMinutes;
        }

        if (null !== $this->jobReservedPolicy) {
            $res['JobReservedPolicy'] = $this->jobReservedPolicy;
        }

        if (null !== $this->modelConfig) {
            $res['ModelConfig'] = null !== $this->modelConfig ? $this->modelConfig->toArray($noStream) : $this->modelConfig;
        }

        if (null !== $this->oversoldType) {
            $res['OversoldType'] = $this->oversoldType;
        }

        if (null !== $this->perfTracker) {
            $res['PerfTracker'] = null !== $this->perfTracker ? $this->perfTracker->toArray($noStream) : $this->perfTracker;
        }

        if (null !== $this->pipelineId) {
            $res['PipelineId'] = $this->pipelineId;
        }

        if (null !== $this->sanityCheckArgs) {
            $res['SanityCheckArgs'] = $this->sanityCheckArgs;
        }

        if (null !== $this->shell) {
            $res['Shell'] = $this->shell;
        }

        if (null !== $this->tags) {
            if (\is_array($this->tags)) {
                $res['Tags'] = [];
                foreach ($this->tags as $key1 => $value1) {
                    $res['Tags'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->terminationGracePeriodSeconds) {
            $res['TerminationGracePeriodSeconds'] = $this->terminationGracePeriodSeconds;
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
        if (isset($map['AdvancedSettings'])) {
            if (!empty($map['AdvancedSettings'])) {
                $model->advancedSettings = [];
                foreach ($map['AdvancedSettings'] as $key1 => $value1) {
                    $model->advancedSettings[$key1] = $value1;
                }
            }
        }

        if (isset($map['AllocateAllRDMADevices'])) {
            $model->allocateAllRDMADevices = $map['AllocateAllRDMADevices'];
        }

        if (isset($map['AllowUnschedulableNodes'])) {
            $model->allowUnschedulableNodes = $map['AllowUnschedulableNodes'];
        }

        if (isset($map['BusinessUserId'])) {
            $model->businessUserId = $map['BusinessUserId'];
        }

        if (isset($map['Caller'])) {
            $model->caller = $map['Caller'];
        }

        if (isset($map['CrossAccountVpcs'])) {
            if (!empty($map['CrossAccountVpcs'])) {
                $model->crossAccountVpcs = [];
                $n1 = 0;
                foreach ($map['CrossAccountVpcs'] as $item1) {
                    $model->crossAccountVpcs[$n1] = UserVpc::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['DataJuicerConfig'])) {
            $model->dataJuicerConfig = DataJuicerConfig::fromMap($map['DataJuicerConfig']);
        }

        if (isset($map['DisableEcsStockCheck'])) {
            $model->disableEcsStockCheck = $map['DisableEcsStockCheck'];
        }

        if (isset($map['Driver'])) {
            $model->driver = $map['Driver'];
        }

        if (isset($map['ElasticSpotJobMaxRestartTimes'])) {
            $model->elasticSpotJobMaxRestartTimes = $map['ElasticSpotJobMaxRestartTimes'];
        }

        if (isset($map['EnableCPUAffinity'])) {
            $model->enableCPUAffinity = $map['EnableCPUAffinity'];
        }

        if (isset($map['EnableDSWDev'])) {
            $model->enableDSWDev = $map['EnableDSWDev'];
        }

        if (isset($map['EnableErrorMonitoringInAIMaster'])) {
            $model->enableErrorMonitoringInAIMaster = $map['EnableErrorMonitoringInAIMaster'];
        }

        if (isset($map['EnableIntraJobSSH'])) {
            $model->enableIntraJobSSH = $map['EnableIntraJobSSH'];
        }

        if (isset($map['EnableOssAppend'])) {
            $model->enableOssAppend = $map['EnableOssAppend'];
        }

        if (isset($map['EnableRDMA'])) {
            $model->enableRDMA = $map['EnableRDMA'];
        }

        if (isset($map['EnableSanityCheck'])) {
            $model->enableSanityCheck = $map['EnableSanityCheck'];
        }

        if (isset($map['EnableTideResource'])) {
            $model->enableTideResource = $map['EnableTideResource'];
        }

        if (isset($map['ErrorMonitoringArgs'])) {
            $model->errorMonitoringArgs = $map['ErrorMonitoringArgs'];
        }

        if (isset($map['JobReservedMinutes'])) {
            $model->jobReservedMinutes = $map['JobReservedMinutes'];
        }

        if (isset($map['JobReservedPolicy'])) {
            $model->jobReservedPolicy = $map['JobReservedPolicy'];
        }

        if (isset($map['ModelConfig'])) {
            $model->modelConfig = ModelConfig::fromMap($map['ModelConfig']);
        }

        if (isset($map['OversoldType'])) {
            $model->oversoldType = $map['OversoldType'];
        }

        if (isset($map['PerfTracker'])) {
            $model->perfTracker = perfTracker::fromMap($map['PerfTracker']);
        }

        if (isset($map['PipelineId'])) {
            $model->pipelineId = $map['PipelineId'];
        }

        if (isset($map['SanityCheckArgs'])) {
            $model->sanityCheckArgs = $map['SanityCheckArgs'];
        }

        if (isset($map['Shell'])) {
            $model->shell = $map['Shell'];
        }

        if (isset($map['Tags'])) {
            if (!empty($map['Tags'])) {
                $model->tags = [];
                foreach ($map['Tags'] as $key1 => $value1) {
                    $model->tags[$key1] = $value1;
                }
            }
        }

        if (isset($map['TerminationGracePeriodSeconds'])) {
            $model->terminationGracePeriodSeconds = $map['TerminationGracePeriodSeconds'];
        }

        return $model;
    }
}
