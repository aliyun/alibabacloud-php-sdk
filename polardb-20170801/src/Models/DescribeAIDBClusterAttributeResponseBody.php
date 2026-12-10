<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardb\V20170801\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Polardb\V20170801\Models\DescribeAIDBClusterAttributeResponseBody\DBNodes;
use AlibabaCloud\SDK\Polardb\V20170801\Models\DescribeAIDBClusterAttributeResponseBody\endpointList;
use AlibabaCloud\SDK\Polardb\V20170801\Models\DescribeAIDBClusterAttributeResponseBody\items;
use AlibabaCloud\SDK\Polardb\V20170801\Models\DescribeAIDBClusterAttributeResponseBody\securityIPGroups;
use AlibabaCloud\SDK\Polardb\V20170801\Models\DescribeAIDBClusterAttributeResponseBody\supportedApis;
use AlibabaCloud\SDK\Polardb\V20170801\Models\DescribeAIDBClusterAttributeResponseBody\timeSlicesInfo;
use AlibabaCloud\SDK\Polardb\V20170801\Models\DescribeAIDBClusterAttributeResponseBody\vnodeKubernetesConfig;
use AlibabaCloud\SDK\Polardb\V20170801\Models\DescribeAIDBClusterAttributeResponseBody\volumes;

class DescribeAIDBClusterAttributeResponseBody extends Model
{
    /**
     * @var string
     */
    public $aiNodeType;

    /**
     * @var string
     */
    public $apiKey;

    /**
     * @var string
     */
    public $baseModelName;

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
    public $customOssBucketName;

    /**
     * @var string
     */
    public $customOssBucketPath;

    /**
     * @var string
     */
    public $customOssPath;

    /**
     * @var string
     */
    public $DBClusterDescription;

    /**
     * @var string
     */
    public $DBClusterId;

    /**
     * @var string
     */
    public $DBClusterStatus;

    /**
     * @var string
     */
    public $DBInstanceStatusDesc;

    /**
     * @var DBNodes[]
     */
    public $DBNodes;

    /**
     * @var string
     */
    public $DBVersion;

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
    public $ecsSecurityGroupId;

    /**
     * @var endpointList[]
     */
    public $endpointList;

    /**
     * @var bool
     */
    public $engineMetricCollectEnabled;

    /**
     * @var string
     */
    public $expireTime;

    /**
     * @var bool
     */
    public $expired;

    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var bool
     */
    public $gpuMetricCollectEnabled;

    /**
     * @var string
     */
    public $imageName;

    /**
     * @var string
     */
    public $inferenceEngine;

    /**
     * @var string
     */
    public $internalIp;

    /**
     * @var items[]
     */
    public $items;

    /**
     * @var string
     */
    public $KVCacheInstanceId;

    /**
     * @var string
     */
    public $kubeClusterId;

    /**
     * @var string
     */
    public $lockMode;

    /**
     * @var string
     */
    public $maxQPM;

    /**
     * @var string
     */
    public $maxTPM;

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
    public $ossPath;

    /**
     * @var string
     */
    public $payType;

    /**
     * @var string
     */
    public $pfsInstanceId;

    /**
     * @var string
     */
    public $pfsPath;

    /**
     * @var string
     */
    public $previousCustomOssPath;

    /**
     * @var string
     */
    public $publicIp;

    /**
     * @var string
     */
    public $publicWeightId;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $runType;

    /**
     * @var securityIPGroups[]
     */
    public $securityIPGroups;

    /**
     * @var string
     */
    public $source;

    /**
     * @var string
     */
    public $storageType;

    /**
     * @var supportedApis[]
     */
    public $supportedApis;

    /**
     * @var timeSlicesInfo
     */
    public $timeSlicesInfo;

    /**
     * @var string
     */
    public $timeSlicesType;

    /**
     * @var string
     */
    public $VPCId;

    /**
     * @var string
     */
    public $vSwitchId;

    /**
     * @var vnodeKubernetesConfig
     */
    public $vnodeKubernetesConfig;

    /**
     * @var volumes[]
     */
    public $volumes;

    /**
     * @var string
     */
    public $zoneId;

    /**
     * @var string
     */
    public $zoneIds;
    protected $_name = [
        'aiNodeType' => 'AiNodeType',
        'apiKey' => 'ApiKey',
        'baseModelName' => 'BaseModelName',
        'command' => 'Command',
        'containerEnv' => 'ContainerEnv',
        'creationTime' => 'CreationTime',
        'currentCapacity' => 'CurrentCapacity',
        'customModelName' => 'CustomModelName',
        'customOssBucketName' => 'CustomOssBucketName',
        'customOssBucketPath' => 'CustomOssBucketPath',
        'customOssPath' => 'CustomOssPath',
        'DBClusterDescription' => 'DBClusterDescription',
        'DBClusterId' => 'DBClusterId',
        'DBClusterStatus' => 'DBClusterStatus',
        'DBInstanceStatusDesc' => 'DBInstanceStatusDesc',
        'DBNodes' => 'DBNodes',
        'DBVersion' => 'DBVersion',
        'dedicatedHostModel' => 'DedicatedHostModel',
        'deployForm' => 'DeployForm',
        'directCommand' => 'DirectCommand',
        'displayModelName' => 'DisplayModelName',
        'ecsSecurityGroupId' => 'EcsSecurityGroupId',
        'endpointList' => 'EndpointList',
        'engineMetricCollectEnabled' => 'EngineMetricCollectEnabled',
        'expireTime' => 'ExpireTime',
        'expired' => 'Expired',
        'gatewayId' => 'GatewayId',
        'gpuMetricCollectEnabled' => 'GpuMetricCollectEnabled',
        'imageName' => 'ImageName',
        'inferenceEngine' => 'InferenceEngine',
        'internalIp' => 'InternalIp',
        'items' => 'Items',
        'KVCacheInstanceId' => 'KVCacheInstanceId',
        'kubeClusterId' => 'KubeClusterId',
        'lockMode' => 'LockMode',
        'maxQPM' => 'MaxQPM',
        'maxTPM' => 'MaxTPM',
        'modelId' => 'ModelId',
        'modelName' => 'ModelName',
        'modelParams' => 'ModelParams',
        'modelSpaceName' => 'ModelSpaceName',
        'modelType' => 'ModelType',
        'ossPath' => 'OssPath',
        'payType' => 'PayType',
        'pfsInstanceId' => 'PfsInstanceId',
        'pfsPath' => 'PfsPath',
        'previousCustomOssPath' => 'PreviousCustomOssPath',
        'publicIp' => 'PublicIp',
        'publicWeightId' => 'PublicWeightId',
        'regionId' => 'RegionId',
        'requestId' => 'RequestId',
        'runType' => 'RunType',
        'securityIPGroups' => 'SecurityIPGroups',
        'source' => 'Source',
        'storageType' => 'StorageType',
        'supportedApis' => 'SupportedApis',
        'timeSlicesInfo' => 'TimeSlicesInfo',
        'timeSlicesType' => 'TimeSlicesType',
        'VPCId' => 'VPCId',
        'vSwitchId' => 'VSwitchId',
        'vnodeKubernetesConfig' => 'VnodeKubernetesConfig',
        'volumes' => 'Volumes',
        'zoneId' => 'ZoneId',
        'zoneIds' => 'ZoneIds',
    ];

    public function validate()
    {
        if (\is_array($this->containerEnv)) {
            Model::validateArray($this->containerEnv);
        }
        if (\is_array($this->DBNodes)) {
            Model::validateArray($this->DBNodes);
        }
        if (\is_array($this->endpointList)) {
            Model::validateArray($this->endpointList);
        }
        if (\is_array($this->items)) {
            Model::validateArray($this->items);
        }
        if (\is_array($this->modelParams)) {
            Model::validateArray($this->modelParams);
        }
        if (\is_array($this->securityIPGroups)) {
            Model::validateArray($this->securityIPGroups);
        }
        if (\is_array($this->supportedApis)) {
            Model::validateArray($this->supportedApis);
        }
        if (null !== $this->timeSlicesInfo) {
            $this->timeSlicesInfo->validate();
        }
        if (null !== $this->vnodeKubernetesConfig) {
            $this->vnodeKubernetesConfig->validate();
        }
        if (\is_array($this->volumes)) {
            Model::validateArray($this->volumes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aiNodeType) {
            $res['AiNodeType'] = $this->aiNodeType;
        }

        if (null !== $this->apiKey) {
            $res['ApiKey'] = $this->apiKey;
        }

        if (null !== $this->baseModelName) {
            $res['BaseModelName'] = $this->baseModelName;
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

        if (null !== $this->creationTime) {
            $res['CreationTime'] = $this->creationTime;
        }

        if (null !== $this->currentCapacity) {
            $res['CurrentCapacity'] = $this->currentCapacity;
        }

        if (null !== $this->customModelName) {
            $res['CustomModelName'] = $this->customModelName;
        }

        if (null !== $this->customOssBucketName) {
            $res['CustomOssBucketName'] = $this->customOssBucketName;
        }

        if (null !== $this->customOssBucketPath) {
            $res['CustomOssBucketPath'] = $this->customOssBucketPath;
        }

        if (null !== $this->customOssPath) {
            $res['CustomOssPath'] = $this->customOssPath;
        }

        if (null !== $this->DBClusterDescription) {
            $res['DBClusterDescription'] = $this->DBClusterDescription;
        }

        if (null !== $this->DBClusterId) {
            $res['DBClusterId'] = $this->DBClusterId;
        }

        if (null !== $this->DBClusterStatus) {
            $res['DBClusterStatus'] = $this->DBClusterStatus;
        }

        if (null !== $this->DBInstanceStatusDesc) {
            $res['DBInstanceStatusDesc'] = $this->DBInstanceStatusDesc;
        }

        if (null !== $this->DBNodes) {
            if (\is_array($this->DBNodes)) {
                $res['DBNodes'] = [];
                $n1 = 0;
                foreach ($this->DBNodes as $item1) {
                    $res['DBNodes'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->DBVersion) {
            $res['DBVersion'] = $this->DBVersion;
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

        if (null !== $this->ecsSecurityGroupId) {
            $res['EcsSecurityGroupId'] = $this->ecsSecurityGroupId;
        }

        if (null !== $this->endpointList) {
            if (\is_array($this->endpointList)) {
                $res['EndpointList'] = [];
                $n1 = 0;
                foreach ($this->endpointList as $item1) {
                    $res['EndpointList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->engineMetricCollectEnabled) {
            $res['EngineMetricCollectEnabled'] = $this->engineMetricCollectEnabled;
        }

        if (null !== $this->expireTime) {
            $res['ExpireTime'] = $this->expireTime;
        }

        if (null !== $this->expired) {
            $res['Expired'] = $this->expired;
        }

        if (null !== $this->gatewayId) {
            $res['GatewayId'] = $this->gatewayId;
        }

        if (null !== $this->gpuMetricCollectEnabled) {
            $res['GpuMetricCollectEnabled'] = $this->gpuMetricCollectEnabled;
        }

        if (null !== $this->imageName) {
            $res['ImageName'] = $this->imageName;
        }

        if (null !== $this->inferenceEngine) {
            $res['InferenceEngine'] = $this->inferenceEngine;
        }

        if (null !== $this->internalIp) {
            $res['InternalIp'] = $this->internalIp;
        }

        if (null !== $this->items) {
            if (\is_array($this->items)) {
                $res['Items'] = [];
                $n1 = 0;
                foreach ($this->items as $item1) {
                    $res['Items'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->KVCacheInstanceId) {
            $res['KVCacheInstanceId'] = $this->KVCacheInstanceId;
        }

        if (null !== $this->kubeClusterId) {
            $res['KubeClusterId'] = $this->kubeClusterId;
        }

        if (null !== $this->lockMode) {
            $res['LockMode'] = $this->lockMode;
        }

        if (null !== $this->maxQPM) {
            $res['MaxQPM'] = $this->maxQPM;
        }

        if (null !== $this->maxTPM) {
            $res['MaxTPM'] = $this->maxTPM;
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

        if (null !== $this->ossPath) {
            $res['OssPath'] = $this->ossPath;
        }

        if (null !== $this->payType) {
            $res['PayType'] = $this->payType;
        }

        if (null !== $this->pfsInstanceId) {
            $res['PfsInstanceId'] = $this->pfsInstanceId;
        }

        if (null !== $this->pfsPath) {
            $res['PfsPath'] = $this->pfsPath;
        }

        if (null !== $this->previousCustomOssPath) {
            $res['PreviousCustomOssPath'] = $this->previousCustomOssPath;
        }

        if (null !== $this->publicIp) {
            $res['PublicIp'] = $this->publicIp;
        }

        if (null !== $this->publicWeightId) {
            $res['PublicWeightId'] = $this->publicWeightId;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->runType) {
            $res['RunType'] = $this->runType;
        }

        if (null !== $this->securityIPGroups) {
            if (\is_array($this->securityIPGroups)) {
                $res['SecurityIPGroups'] = [];
                $n1 = 0;
                foreach ($this->securityIPGroups as $item1) {
                    $res['SecurityIPGroups'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->source) {
            $res['Source'] = $this->source;
        }

        if (null !== $this->storageType) {
            $res['StorageType'] = $this->storageType;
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

        if (null !== $this->timeSlicesInfo) {
            $res['TimeSlicesInfo'] = null !== $this->timeSlicesInfo ? $this->timeSlicesInfo->toArray($noStream) : $this->timeSlicesInfo;
        }

        if (null !== $this->timeSlicesType) {
            $res['TimeSlicesType'] = $this->timeSlicesType;
        }

        if (null !== $this->VPCId) {
            $res['VPCId'] = $this->VPCId;
        }

        if (null !== $this->vSwitchId) {
            $res['VSwitchId'] = $this->vSwitchId;
        }

        if (null !== $this->vnodeKubernetesConfig) {
            $res['VnodeKubernetesConfig'] = null !== $this->vnodeKubernetesConfig ? $this->vnodeKubernetesConfig->toArray($noStream) : $this->vnodeKubernetesConfig;
        }

        if (null !== $this->volumes) {
            if (\is_array($this->volumes)) {
                $res['Volumes'] = [];
                $n1 = 0;
                foreach ($this->volumes as $item1) {
                    $res['Volumes'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->zoneId) {
            $res['ZoneId'] = $this->zoneId;
        }

        if (null !== $this->zoneIds) {
            $res['ZoneIds'] = $this->zoneIds;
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
        if (isset($map['AiNodeType'])) {
            $model->aiNodeType = $map['AiNodeType'];
        }

        if (isset($map['ApiKey'])) {
            $model->apiKey = $map['ApiKey'];
        }

        if (isset($map['BaseModelName'])) {
            $model->baseModelName = $map['BaseModelName'];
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

        if (isset($map['CreationTime'])) {
            $model->creationTime = $map['CreationTime'];
        }

        if (isset($map['CurrentCapacity'])) {
            $model->currentCapacity = $map['CurrentCapacity'];
        }

        if (isset($map['CustomModelName'])) {
            $model->customModelName = $map['CustomModelName'];
        }

        if (isset($map['CustomOssBucketName'])) {
            $model->customOssBucketName = $map['CustomOssBucketName'];
        }

        if (isset($map['CustomOssBucketPath'])) {
            $model->customOssBucketPath = $map['CustomOssBucketPath'];
        }

        if (isset($map['CustomOssPath'])) {
            $model->customOssPath = $map['CustomOssPath'];
        }

        if (isset($map['DBClusterDescription'])) {
            $model->DBClusterDescription = $map['DBClusterDescription'];
        }

        if (isset($map['DBClusterId'])) {
            $model->DBClusterId = $map['DBClusterId'];
        }

        if (isset($map['DBClusterStatus'])) {
            $model->DBClusterStatus = $map['DBClusterStatus'];
        }

        if (isset($map['DBInstanceStatusDesc'])) {
            $model->DBInstanceStatusDesc = $map['DBInstanceStatusDesc'];
        }

        if (isset($map['DBNodes'])) {
            if (!empty($map['DBNodes'])) {
                $model->DBNodes = [];
                $n1 = 0;
                foreach ($map['DBNodes'] as $item1) {
                    $model->DBNodes[$n1] = DBNodes::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['DBVersion'])) {
            $model->DBVersion = $map['DBVersion'];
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

        if (isset($map['EcsSecurityGroupId'])) {
            $model->ecsSecurityGroupId = $map['EcsSecurityGroupId'];
        }

        if (isset($map['EndpointList'])) {
            if (!empty($map['EndpointList'])) {
                $model->endpointList = [];
                $n1 = 0;
                foreach ($map['EndpointList'] as $item1) {
                    $model->endpointList[$n1] = endpointList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['EngineMetricCollectEnabled'])) {
            $model->engineMetricCollectEnabled = $map['EngineMetricCollectEnabled'];
        }

        if (isset($map['ExpireTime'])) {
            $model->expireTime = $map['ExpireTime'];
        }

        if (isset($map['Expired'])) {
            $model->expired = $map['Expired'];
        }

        if (isset($map['GatewayId'])) {
            $model->gatewayId = $map['GatewayId'];
        }

        if (isset($map['GpuMetricCollectEnabled'])) {
            $model->gpuMetricCollectEnabled = $map['GpuMetricCollectEnabled'];
        }

        if (isset($map['ImageName'])) {
            $model->imageName = $map['ImageName'];
        }

        if (isset($map['InferenceEngine'])) {
            $model->inferenceEngine = $map['InferenceEngine'];
        }

        if (isset($map['InternalIp'])) {
            $model->internalIp = $map['InternalIp'];
        }

        if (isset($map['Items'])) {
            if (!empty($map['Items'])) {
                $model->items = [];
                $n1 = 0;
                foreach ($map['Items'] as $item1) {
                    $model->items[$n1] = items::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['KVCacheInstanceId'])) {
            $model->KVCacheInstanceId = $map['KVCacheInstanceId'];
        }

        if (isset($map['KubeClusterId'])) {
            $model->kubeClusterId = $map['KubeClusterId'];
        }

        if (isset($map['LockMode'])) {
            $model->lockMode = $map['LockMode'];
        }

        if (isset($map['MaxQPM'])) {
            $model->maxQPM = $map['MaxQPM'];
        }

        if (isset($map['MaxTPM'])) {
            $model->maxTPM = $map['MaxTPM'];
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

        if (isset($map['OssPath'])) {
            $model->ossPath = $map['OssPath'];
        }

        if (isset($map['PayType'])) {
            $model->payType = $map['PayType'];
        }

        if (isset($map['PfsInstanceId'])) {
            $model->pfsInstanceId = $map['PfsInstanceId'];
        }

        if (isset($map['PfsPath'])) {
            $model->pfsPath = $map['PfsPath'];
        }

        if (isset($map['PreviousCustomOssPath'])) {
            $model->previousCustomOssPath = $map['PreviousCustomOssPath'];
        }

        if (isset($map['PublicIp'])) {
            $model->publicIp = $map['PublicIp'];
        }

        if (isset($map['PublicWeightId'])) {
            $model->publicWeightId = $map['PublicWeightId'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['RunType'])) {
            $model->runType = $map['RunType'];
        }

        if (isset($map['SecurityIPGroups'])) {
            if (!empty($map['SecurityIPGroups'])) {
                $model->securityIPGroups = [];
                $n1 = 0;
                foreach ($map['SecurityIPGroups'] as $item1) {
                    $model->securityIPGroups[$n1] = securityIPGroups::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Source'])) {
            $model->source = $map['Source'];
        }

        if (isset($map['StorageType'])) {
            $model->storageType = $map['StorageType'];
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

        if (isset($map['TimeSlicesInfo'])) {
            $model->timeSlicesInfo = timeSlicesInfo::fromMap($map['TimeSlicesInfo']);
        }

        if (isset($map['TimeSlicesType'])) {
            $model->timeSlicesType = $map['TimeSlicesType'];
        }

        if (isset($map['VPCId'])) {
            $model->VPCId = $map['VPCId'];
        }

        if (isset($map['VSwitchId'])) {
            $model->vSwitchId = $map['VSwitchId'];
        }

        if (isset($map['VnodeKubernetesConfig'])) {
            $model->vnodeKubernetesConfig = vnodeKubernetesConfig::fromMap($map['VnodeKubernetesConfig']);
        }

        if (isset($map['Volumes'])) {
            if (!empty($map['Volumes'])) {
                $model->volumes = [];
                $n1 = 0;
                foreach ($map['Volumes'] as $item1) {
                    $model->volumes[$n1] = volumes::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ZoneId'])) {
            $model->zoneId = $map['ZoneId'];
        }

        if (isset($map['ZoneIds'])) {
            $model->zoneIds = $map['ZoneIds'];
        }

        return $model;
    }
}
