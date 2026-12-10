<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardb\V20170801\Models\DescribeAIDBClusterAttributeResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Polardb\V20170801\Models\DescribeAIDBClusterAttributeResponseBody\DBNodes\childVolumes;
use AlibabaCloud\SDK\Polardb\V20170801\Models\DescribeAIDBClusterAttributeResponseBody\DBNodes\supportedApis;

class DBNodes extends Model
{
    /**
     * @var childVolumes[]
     */
    public $childVolumes;

    /**
     * @var string
     */
    public $command;

    /**
     * @var string[]
     */
    public $containerEnv;

    /**
     * @var string
     */
    public $cpuCores;

    /**
     * @var string
     */
    public $creationTime;

    /**
     * @var int
     */
    public $currentCapacity;

    /**
     * @var string
     */
    public $customModelName;

    /**
     * @var string
     */
    public $DBInstanceClass;

    /**
     * @var string
     */
    public $DBInstanceStatus;

    /**
     * @var string
     */
    public $DBInstanceStatusDesc;

    /**
     * @var string
     */
    public $DBNodeClass;

    /**
     * @var string
     */
    public $DBNodeDescription;

    /**
     * @var string
     */
    public $DBNodeId;

    /**
     * @var string
     */
    public $DBNodeStatus;

    /**
     * @var bool
     */
    public $dedicatedHostModel;

    /**
     * @var string
     */
    public $deployForm;

    /**
     * @var string
     */
    public $directCommand;

    /**
     * @var string
     */
    public $displayModelName;

    /**
     * @var string
     */
    public $GPU;

    /**
     * @var string
     */
    public $imageName;

    /**
     * @var string
     */
    public $linkIP;

    /**
     * @var string
     */
    public $logIndex;

    /**
     * @var string
     */
    public $memorySize;

    /**
     * @var mixed
     */
    public $modelId;

    /**
     * @var string
     */
    public $modelName;

    /**
     * @var mixed[]
     */
    public $modelParams;

    /**
     * @var string
     */
    public $modelSpaceName;

    /**
     * @var string
     */
    public $modelType;

    /**
     * @var string
     */
    public $publicIp;

    /**
     * @var supportedApis[]
     */
    public $supportedApis;

    /**
     * @var string
     */
    public $VNodeId;

    /**
     * @var string
     */
    public $VPCId;

    /**
     * @var string
     */
    public $vSwitchId;

    /**
     * @var string
     */
    public $zoneId;
    protected $_name = [
        'childVolumes' => 'ChildVolumes',
        'command' => 'Command',
        'containerEnv' => 'ContainerEnv',
        'cpuCores' => 'CpuCores',
        'creationTime' => 'CreationTime',
        'currentCapacity' => 'CurrentCapacity',
        'customModelName' => 'CustomModelName',
        'DBInstanceClass' => 'DBInstanceClass',
        'DBInstanceStatus' => 'DBInstanceStatus',
        'DBInstanceStatusDesc' => 'DBInstanceStatusDesc',
        'DBNodeClass' => 'DBNodeClass',
        'DBNodeDescription' => 'DBNodeDescription',
        'DBNodeId' => 'DBNodeId',
        'DBNodeStatus' => 'DBNodeStatus',
        'dedicatedHostModel' => 'DedicatedHostModel',
        'deployForm' => 'DeployForm',
        'directCommand' => 'DirectCommand',
        'displayModelName' => 'DisplayModelName',
        'GPU' => 'GPU',
        'imageName' => 'ImageName',
        'linkIP' => 'LinkIP',
        'logIndex' => 'LogIndex',
        'memorySize' => 'MemorySize',
        'modelId' => 'ModelId',
        'modelName' => 'ModelName',
        'modelParams' => 'ModelParams',
        'modelSpaceName' => 'ModelSpaceName',
        'modelType' => 'ModelType',
        'publicIp' => 'PublicIp',
        'supportedApis' => 'SupportedApis',
        'VNodeId' => 'VNodeId',
        'VPCId' => 'VPCId',
        'vSwitchId' => 'VSwitchId',
        'zoneId' => 'ZoneId',
    ];

    public function validate()
    {
        if (\is_array($this->childVolumes)) {
            Model::validateArray($this->childVolumes);
        }
        if (\is_array($this->containerEnv)) {
            Model::validateArray($this->containerEnv);
        }
        if (\is_array($this->modelParams)) {
            Model::validateArray($this->modelParams);
        }
        if (\is_array($this->supportedApis)) {
            Model::validateArray($this->supportedApis);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->childVolumes) {
            if (\is_array($this->childVolumes)) {
                $res['ChildVolumes'] = [];
                $n1 = 0;
                foreach ($this->childVolumes as $item1) {
                    $res['ChildVolumes'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->command) {
            $res['Command'] = $this->command;
        }

        if (null !== $this->containerEnv) {
            if (\is_array($this->containerEnv)) {
                $res['ContainerEnv'] = [];
                foreach ($this->containerEnv as $key1 => $value1) {
                    $res['ContainerEnv'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->cpuCores) {
            $res['CpuCores'] = $this->cpuCores;
        }

        if (null !== $this->creationTime) {
            $res['CreationTime'] = $this->creationTime;
        }

        if (null !== $this->currentCapacity) {
            $res['CurrentCapacity'] = $this->currentCapacity;
        }

        if (null !== $this->customModelName) {
            $res['CustomModelName'] = $this->customModelName;
        }

        if (null !== $this->DBInstanceClass) {
            $res['DBInstanceClass'] = $this->DBInstanceClass;
        }

        if (null !== $this->DBInstanceStatus) {
            $res['DBInstanceStatus'] = $this->DBInstanceStatus;
        }

        if (null !== $this->DBInstanceStatusDesc) {
            $res['DBInstanceStatusDesc'] = $this->DBInstanceStatusDesc;
        }

        if (null !== $this->DBNodeClass) {
            $res['DBNodeClass'] = $this->DBNodeClass;
        }

        if (null !== $this->DBNodeDescription) {
            $res['DBNodeDescription'] = $this->DBNodeDescription;
        }

        if (null !== $this->DBNodeId) {
            $res['DBNodeId'] = $this->DBNodeId;
        }

        if (null !== $this->DBNodeStatus) {
            $res['DBNodeStatus'] = $this->DBNodeStatus;
        }

        if (null !== $this->dedicatedHostModel) {
            $res['DedicatedHostModel'] = $this->dedicatedHostModel;
        }

        if (null !== $this->deployForm) {
            $res['DeployForm'] = $this->deployForm;
        }

        if (null !== $this->directCommand) {
            $res['DirectCommand'] = $this->directCommand;
        }

        if (null !== $this->displayModelName) {
            $res['DisplayModelName'] = $this->displayModelName;
        }

        if (null !== $this->GPU) {
            $res['GPU'] = $this->GPU;
        }

        if (null !== $this->imageName) {
            $res['ImageName'] = $this->imageName;
        }

        if (null !== $this->linkIP) {
            $res['LinkIP'] = $this->linkIP;
        }

        if (null !== $this->logIndex) {
            $res['LogIndex'] = $this->logIndex;
        }

        if (null !== $this->memorySize) {
            $res['MemorySize'] = $this->memorySize;
        }

        if (null !== $this->modelId) {
            $res['ModelId'] = $this->modelId;
        }

        if (null !== $this->modelName) {
            $res['ModelName'] = $this->modelName;
        }

        if (null !== $this->modelParams) {
            if (\is_array($this->modelParams)) {
                $res['ModelParams'] = [];
                foreach ($this->modelParams as $key1 => $value1) {
                    $res['ModelParams'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->modelSpaceName) {
            $res['ModelSpaceName'] = $this->modelSpaceName;
        }

        if (null !== $this->modelType) {
            $res['ModelType'] = $this->modelType;
        }

        if (null !== $this->publicIp) {
            $res['PublicIp'] = $this->publicIp;
        }

        if (null !== $this->supportedApis) {
            if (\is_array($this->supportedApis)) {
                $res['SupportedApis'] = [];
                $n1 = 0;
                foreach ($this->supportedApis as $item1) {
                    $res['SupportedApis'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->VNodeId) {
            $res['VNodeId'] = $this->VNodeId;
        }

        if (null !== $this->VPCId) {
            $res['VPCId'] = $this->VPCId;
        }

        if (null !== $this->vSwitchId) {
            $res['VSwitchId'] = $this->vSwitchId;
        }

        if (null !== $this->zoneId) {
            $res['ZoneId'] = $this->zoneId;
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
        if (isset($map['ChildVolumes'])) {
            if (!empty($map['ChildVolumes'])) {
                $model->childVolumes = [];
                $n1 = 0;
                foreach ($map['ChildVolumes'] as $item1) {
                    $model->childVolumes[$n1] = childVolumes::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Command'])) {
            $model->command = $map['Command'];
        }

        if (isset($map['ContainerEnv'])) {
            if (!empty($map['ContainerEnv'])) {
                $model->containerEnv = [];
                foreach ($map['ContainerEnv'] as $key1 => $value1) {
                    $model->containerEnv[$key1] = $value1;
                }
            }
        }

        if (isset($map['CpuCores'])) {
            $model->cpuCores = $map['CpuCores'];
        }

        if (isset($map['CreationTime'])) {
            $model->creationTime = $map['CreationTime'];
        }

        if (isset($map['CurrentCapacity'])) {
            $model->currentCapacity = $map['CurrentCapacity'];
        }

        if (isset($map['CustomModelName'])) {
            $model->customModelName = $map['CustomModelName'];
        }

        if (isset($map['DBInstanceClass'])) {
            $model->DBInstanceClass = $map['DBInstanceClass'];
        }

        if (isset($map['DBInstanceStatus'])) {
            $model->DBInstanceStatus = $map['DBInstanceStatus'];
        }

        if (isset($map['DBInstanceStatusDesc'])) {
            $model->DBInstanceStatusDesc = $map['DBInstanceStatusDesc'];
        }

        if (isset($map['DBNodeClass'])) {
            $model->DBNodeClass = $map['DBNodeClass'];
        }

        if (isset($map['DBNodeDescription'])) {
            $model->DBNodeDescription = $map['DBNodeDescription'];
        }

        if (isset($map['DBNodeId'])) {
            $model->DBNodeId = $map['DBNodeId'];
        }

        if (isset($map['DBNodeStatus'])) {
            $model->DBNodeStatus = $map['DBNodeStatus'];
        }

        if (isset($map['DedicatedHostModel'])) {
            $model->dedicatedHostModel = $map['DedicatedHostModel'];
        }

        if (isset($map['DeployForm'])) {
            $model->deployForm = $map['DeployForm'];
        }

        if (isset($map['DirectCommand'])) {
            $model->directCommand = $map['DirectCommand'];
        }

        if (isset($map['DisplayModelName'])) {
            $model->displayModelName = $map['DisplayModelName'];
        }

        if (isset($map['GPU'])) {
            $model->GPU = $map['GPU'];
        }

        if (isset($map['ImageName'])) {
            $model->imageName = $map['ImageName'];
        }

        if (isset($map['LinkIP'])) {
            $model->linkIP = $map['LinkIP'];
        }

        if (isset($map['LogIndex'])) {
            $model->logIndex = $map['LogIndex'];
        }

        if (isset($map['MemorySize'])) {
            $model->memorySize = $map['MemorySize'];
        }

        if (isset($map['ModelId'])) {
            $model->modelId = $map['ModelId'];
        }

        if (isset($map['ModelName'])) {
            $model->modelName = $map['ModelName'];
        }

        if (isset($map['ModelParams'])) {
            if (!empty($map['ModelParams'])) {
                $model->modelParams = [];
                foreach ($map['ModelParams'] as $key1 => $value1) {
                    $model->modelParams[$key1] = $value1;
                }
            }
        }

        if (isset($map['ModelSpaceName'])) {
            $model->modelSpaceName = $map['ModelSpaceName'];
        }

        if (isset($map['ModelType'])) {
            $model->modelType = $map['ModelType'];
        }

        if (isset($map['PublicIp'])) {
            $model->publicIp = $map['PublicIp'];
        }

        if (isset($map['SupportedApis'])) {
            if (!empty($map['SupportedApis'])) {
                $model->supportedApis = [];
                $n1 = 0;
                foreach ($map['SupportedApis'] as $item1) {
                    $model->supportedApis[$n1] = supportedApis::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['VNodeId'])) {
            $model->VNodeId = $map['VNodeId'];
        }

        if (isset($map['VPCId'])) {
            $model->VPCId = $map['VPCId'];
        }

        if (isset($map['VSwitchId'])) {
            $model->vSwitchId = $map['VSwitchId'];
        }

        if (isset($map['ZoneId'])) {
            $model->zoneId = $map['ZoneId'];
        }

        return $model;
    }
}
