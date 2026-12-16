<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Paidlc\V20201203\Models;

use AlibabaCloud\Dara\Model;

class JobSpec extends Model
{
    /**
     * @var AssignNodeSpec
     */
    public $assignNodeSpec;

    /**
     * @var AutoScalingSpec
     */
    public $autoScalingSpec;

    /**
     * @var bool
     */
    public $considerInSuccessPolicy;

    /**
     * @var string
     */
    public $driver;

    /**
     * @var string
     */
    public $ecsSpec;

    /**
     * @var ElasticSpotSpec[]
     */
    public $elasticSpotSpecs;

    /**
     * @var ExtraPodSpec
     */
    public $extraPodSpec;

    /**
     * @var HyperNodeSchedulingConfig
     */
    public $hyperNodeSchedulingConfig;

    /**
     * @var string
     */
    public $image;

    /**
     * @var ImageConfig
     */
    public $imageConfig;

    /**
     * @var bool
     */
    public $isCheif;

    /**
     * @var bool
     */
    public $isChief;

    /**
     * @var LocalMountSpec[]
     */
    public $localMountSpecs;

    /**
     * @var string
     */
    public $oversoldType;

    /**
     * @var int
     */
    public $podCount;

    /**
     * @var string
     */
    public $quotaId;

    /**
     * @var ResourceConfig
     */
    public $resourceConfig;

    /**
     * @var string
     */
    public $restartPolicy;

    /**
     * @var string
     */
    public $restartScope;

    /**
     * @var ServiceSpec
     */
    public $serviceSpec;

    /**
     * @var SpotSpec
     */
    public $spotSpec;

    /**
     * @var StartupDependency[]
     */
    public $startupDependencies;

    /**
     * @var SystemDisk
     */
    public $systemDisk;

    /**
     * @var string
     */
    public $type;

    /**
     * @var bool
     */
    public $useSpotInstance;

    /**
     * @var string
     */
    public $userCommand;
    protected $_name = [
        'assignNodeSpec' => 'AssignNodeSpec',
        'autoScalingSpec' => 'AutoScalingSpec',
        'considerInSuccessPolicy' => 'ConsiderInSuccessPolicy',
        'driver' => 'Driver',
        'ecsSpec' => 'EcsSpec',
        'elasticSpotSpecs' => 'ElasticSpotSpecs',
        'extraPodSpec' => 'ExtraPodSpec',
        'hyperNodeSchedulingConfig' => 'HyperNodeSchedulingConfig',
        'image' => 'Image',
        'imageConfig' => 'ImageConfig',
        'isCheif' => 'IsCheif',
        'isChief' => 'IsChief',
        'localMountSpecs' => 'LocalMountSpecs',
        'oversoldType' => 'OversoldType',
        'podCount' => 'PodCount',
        'quotaId' => 'QuotaId',
        'resourceConfig' => 'ResourceConfig',
        'restartPolicy' => 'RestartPolicy',
        'restartScope' => 'RestartScope',
        'serviceSpec' => 'ServiceSpec',
        'spotSpec' => 'SpotSpec',
        'startupDependencies' => 'StartupDependencies',
        'systemDisk' => 'SystemDisk',
        'type' => 'Type',
        'useSpotInstance' => 'UseSpotInstance',
        'userCommand' => 'UserCommand',
    ];

    public function validate()
    {
        if (null !== $this->assignNodeSpec) {
            $this->assignNodeSpec->validate();
        }
        if (null !== $this->autoScalingSpec) {
            $this->autoScalingSpec->validate();
        }
        if (\is_array($this->elasticSpotSpecs)) {
            Model::validateArray($this->elasticSpotSpecs);
        }
        if (null !== $this->extraPodSpec) {
            $this->extraPodSpec->validate();
        }
        if (null !== $this->hyperNodeSchedulingConfig) {
            $this->hyperNodeSchedulingConfig->validate();
        }
        if (null !== $this->imageConfig) {
            $this->imageConfig->validate();
        }
        if (\is_array($this->localMountSpecs)) {
            Model::validateArray($this->localMountSpecs);
        }
        if (null !== $this->resourceConfig) {
            $this->resourceConfig->validate();
        }
        if (null !== $this->serviceSpec) {
            $this->serviceSpec->validate();
        }
        if (null !== $this->spotSpec) {
            $this->spotSpec->validate();
        }
        if (\is_array($this->startupDependencies)) {
            Model::validateArray($this->startupDependencies);
        }
        if (null !== $this->systemDisk) {
            $this->systemDisk->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assignNodeSpec) {
            $res['AssignNodeSpec'] = null !== $this->assignNodeSpec ? $this->assignNodeSpec->toArray($noStream) : $this->assignNodeSpec;
        }

        if (null !== $this->autoScalingSpec) {
            $res['AutoScalingSpec'] = null !== $this->autoScalingSpec ? $this->autoScalingSpec->toArray($noStream) : $this->autoScalingSpec;
        }

        if (null !== $this->considerInSuccessPolicy) {
            $res['ConsiderInSuccessPolicy'] = $this->considerInSuccessPolicy;
        }

        if (null !== $this->driver) {
            $res['Driver'] = $this->driver;
        }

        if (null !== $this->ecsSpec) {
            $res['EcsSpec'] = $this->ecsSpec;
        }

        if (null !== $this->elasticSpotSpecs) {
            if (\is_array($this->elasticSpotSpecs)) {
                $res['ElasticSpotSpecs'] = [];
                $n1 = 0;
                foreach ($this->elasticSpotSpecs as $item1) {
                    $res['ElasticSpotSpecs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->extraPodSpec) {
            $res['ExtraPodSpec'] = null !== $this->extraPodSpec ? $this->extraPodSpec->toArray($noStream) : $this->extraPodSpec;
        }

        if (null !== $this->hyperNodeSchedulingConfig) {
            $res['HyperNodeSchedulingConfig'] = null !== $this->hyperNodeSchedulingConfig ? $this->hyperNodeSchedulingConfig->toArray($noStream) : $this->hyperNodeSchedulingConfig;
        }

        if (null !== $this->image) {
            $res['Image'] = $this->image;
        }

        if (null !== $this->imageConfig) {
            $res['ImageConfig'] = null !== $this->imageConfig ? $this->imageConfig->toArray($noStream) : $this->imageConfig;
        }

        if (null !== $this->isCheif) {
            $res['IsCheif'] = $this->isCheif;
        }

        if (null !== $this->isChief) {
            $res['IsChief'] = $this->isChief;
        }

        if (null !== $this->localMountSpecs) {
            if (\is_array($this->localMountSpecs)) {
                $res['LocalMountSpecs'] = [];
                $n1 = 0;
                foreach ($this->localMountSpecs as $item1) {
                    $res['LocalMountSpecs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->oversoldType) {
            $res['OversoldType'] = $this->oversoldType;
        }

        if (null !== $this->podCount) {
            $res['PodCount'] = $this->podCount;
        }

        if (null !== $this->quotaId) {
            $res['QuotaId'] = $this->quotaId;
        }

        if (null !== $this->resourceConfig) {
            $res['ResourceConfig'] = null !== $this->resourceConfig ? $this->resourceConfig->toArray($noStream) : $this->resourceConfig;
        }

        if (null !== $this->restartPolicy) {
            $res['RestartPolicy'] = $this->restartPolicy;
        }

        if (null !== $this->restartScope) {
            $res['RestartScope'] = $this->restartScope;
        }

        if (null !== $this->serviceSpec) {
            $res['ServiceSpec'] = null !== $this->serviceSpec ? $this->serviceSpec->toArray($noStream) : $this->serviceSpec;
        }

        if (null !== $this->spotSpec) {
            $res['SpotSpec'] = null !== $this->spotSpec ? $this->spotSpec->toArray($noStream) : $this->spotSpec;
        }

        if (null !== $this->startupDependencies) {
            if (\is_array($this->startupDependencies)) {
                $res['StartupDependencies'] = [];
                $n1 = 0;
                foreach ($this->startupDependencies as $item1) {
                    $res['StartupDependencies'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->systemDisk) {
            $res['SystemDisk'] = null !== $this->systemDisk ? $this->systemDisk->toArray($noStream) : $this->systemDisk;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
        }

        if (null !== $this->useSpotInstance) {
            $res['UseSpotInstance'] = $this->useSpotInstance;
        }

        if (null !== $this->userCommand) {
            $res['UserCommand'] = $this->userCommand;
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
        if (isset($map['AssignNodeSpec'])) {
            $model->assignNodeSpec = AssignNodeSpec::fromMap($map['AssignNodeSpec']);
        }

        if (isset($map['AutoScalingSpec'])) {
            $model->autoScalingSpec = AutoScalingSpec::fromMap($map['AutoScalingSpec']);
        }

        if (isset($map['ConsiderInSuccessPolicy'])) {
            $model->considerInSuccessPolicy = $map['ConsiderInSuccessPolicy'];
        }

        if (isset($map['Driver'])) {
            $model->driver = $map['Driver'];
        }

        if (isset($map['EcsSpec'])) {
            $model->ecsSpec = $map['EcsSpec'];
        }

        if (isset($map['ElasticSpotSpecs'])) {
            if (!empty($map['ElasticSpotSpecs'])) {
                $model->elasticSpotSpecs = [];
                $n1 = 0;
                foreach ($map['ElasticSpotSpecs'] as $item1) {
                    $model->elasticSpotSpecs[$n1] = ElasticSpotSpec::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ExtraPodSpec'])) {
            $model->extraPodSpec = ExtraPodSpec::fromMap($map['ExtraPodSpec']);
        }

        if (isset($map['HyperNodeSchedulingConfig'])) {
            $model->hyperNodeSchedulingConfig = HyperNodeSchedulingConfig::fromMap($map['HyperNodeSchedulingConfig']);
        }

        if (isset($map['Image'])) {
            $model->image = $map['Image'];
        }

        if (isset($map['ImageConfig'])) {
            $model->imageConfig = ImageConfig::fromMap($map['ImageConfig']);
        }

        if (isset($map['IsCheif'])) {
            $model->isCheif = $map['IsCheif'];
        }

        if (isset($map['IsChief'])) {
            $model->isChief = $map['IsChief'];
        }

        if (isset($map['LocalMountSpecs'])) {
            if (!empty($map['LocalMountSpecs'])) {
                $model->localMountSpecs = [];
                $n1 = 0;
                foreach ($map['LocalMountSpecs'] as $item1) {
                    $model->localMountSpecs[$n1] = LocalMountSpec::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['OversoldType'])) {
            $model->oversoldType = $map['OversoldType'];
        }

        if (isset($map['PodCount'])) {
            $model->podCount = $map['PodCount'];
        }

        if (isset($map['QuotaId'])) {
            $model->quotaId = $map['QuotaId'];
        }

        if (isset($map['ResourceConfig'])) {
            $model->resourceConfig = ResourceConfig::fromMap($map['ResourceConfig']);
        }

        if (isset($map['RestartPolicy'])) {
            $model->restartPolicy = $map['RestartPolicy'];
        }

        if (isset($map['RestartScope'])) {
            $model->restartScope = $map['RestartScope'];
        }

        if (isset($map['ServiceSpec'])) {
            $model->serviceSpec = ServiceSpec::fromMap($map['ServiceSpec']);
        }

        if (isset($map['SpotSpec'])) {
            $model->spotSpec = SpotSpec::fromMap($map['SpotSpec']);
        }

        if (isset($map['StartupDependencies'])) {
            if (!empty($map['StartupDependencies'])) {
                $model->startupDependencies = [];
                $n1 = 0;
                foreach ($map['StartupDependencies'] as $item1) {
                    $model->startupDependencies[$n1] = StartupDependency::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['SystemDisk'])) {
            $model->systemDisk = SystemDisk::fromMap($map['SystemDisk']);
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        if (isset($map['UseSpotInstance'])) {
            $model->useSpotInstance = $map['UseSpotInstance'];
        }

        if (isset($map['UserCommand'])) {
            $model->userCommand = $map['UserCommand'];
        }

        return $model;
    }
}
