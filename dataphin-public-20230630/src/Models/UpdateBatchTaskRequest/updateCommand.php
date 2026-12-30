<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateBatchTaskRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateBatchTaskRequest\updateCommand\conditionScheduleParamList;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateBatchTaskRequest\updateCommand\contextParamList;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateBatchTaskRequest\updateCommand\customScheduleConfig;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateBatchTaskRequest\updateCommand\executeRerunConfig;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateBatchTaskRequest\updateCommand\executeTimeOutConfig;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateBatchTaskRequest\updateCommand\paramList;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateBatchTaskRequest\updateCommand\sparkClientInfo;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateBatchTaskRequest\updateCommand\upStreamList;

class updateCommand extends Model
{
    /**
     * @var int
     */
    public $baseScheduleTemplateId;

    /**
     * @var string
     */
    public $code;

    /**
     * @var bool
     */
    public $conditionScheduleEnable;

    /**
     * @var conditionScheduleParamList[]
     */
    public $conditionScheduleParamList;

    /**
     * @var int
     */
    public $conditionScheduleTemplateId;

    /**
     * @var contextParamList[]
     */
    public $contextParamList;

    /**
     * @var string
     */
    public $cpuResource;

    /**
     * @var string
     */
    public $cronExpression;

    /**
     * @var bool
     */
    public $customCronExpression;

    /**
     * @var customScheduleConfig
     */
    public $customScheduleConfig;

    /**
     * @var string
     */
    public $dataSourceCatalog;

    /**
     * @var string
     */
    public $dataSourceId;

    /**
     * @var string
     */
    public $dataSourceSchema;

    /**
     * @var string
     */
    public $devHttpPath;

    /**
     * @var string
     */
    public $devResourceGroupId;

    /**
     * @var string[]
     */
    public $developOwnerIdList;

    /**
     * @var string
     */
    public $engine;

    /**
     * @var executeRerunConfig
     */
    public $executeRerunConfig;

    /**
     * @var executeTimeOutConfig
     */
    public $executeTimeOutConfig;

    /**
     * @var int
     */
    public $fileId;

    /**
     * @var string
     */
    public $memoryResource;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $nodeDescription;

    /**
     * @var string[]
     */
    public $nodeOutputNameList;

    /**
     * @var int
     */
    public $nodeStatus;

    /**
     * @var string[]
     */
    public $opsOwnerIdList;

    /**
     * @var paramList[]
     */
    public $paramList;

    /**
     * @var int
     */
    public $priority;

    /**
     * @var string
     */
    public $prodHttpPath;

    /**
     * @var int
     */
    public $projectId;

    /**
     * @var string[]
     */
    public $pythonModuleList;

    /**
     * @var string
     */
    public $resourceGroupId;

    /**
     * @var string[]
     */
    public $resourceReferenceList;

    /**
     * @var bool
     */
    public $retryOnTimeoutEnable;

    /**
     * @var string
     */
    public $schedulePeriod;

    /**
     * @var sparkClientInfo
     */
    public $sparkClientInfo;

    /**
     * @var bool
     */
    public $sparkDynamicResourceSwitch;

    /**
     * @var string
     */
    public $sparkResourceEffectScope;

    /**
     * @var string
     */
    public $sparkSqlResourceConfigMap;

    /**
     * @var string[]
     */
    public $taskTagList;

    /**
     * @var int
     */
    public $taskType;

    /**
     * @var upStreamList[]
     */
    public $upStreamList;

    /**
     * @var string
     */
    public $validEndDate;

    /**
     * @var string
     */
    public $validStartDate;
    protected $_name = [
        'baseScheduleTemplateId' => 'BaseScheduleTemplateId',
        'code' => 'Code',
        'conditionScheduleEnable' => 'ConditionScheduleEnable',
        'conditionScheduleParamList' => 'ConditionScheduleParamList',
        'conditionScheduleTemplateId' => 'ConditionScheduleTemplateId',
        'contextParamList' => 'ContextParamList',
        'cpuResource' => 'CpuResource',
        'cronExpression' => 'CronExpression',
        'customCronExpression' => 'CustomCronExpression',
        'customScheduleConfig' => 'CustomScheduleConfig',
        'dataSourceCatalog' => 'DataSourceCatalog',
        'dataSourceId' => 'DataSourceId',
        'dataSourceSchema' => 'DataSourceSchema',
        'devHttpPath' => 'DevHttpPath',
        'devResourceGroupId' => 'DevResourceGroupId',
        'developOwnerIdList' => 'DevelopOwnerIdList',
        'engine' => 'Engine',
        'executeRerunConfig' => 'ExecuteRerunConfig',
        'executeTimeOutConfig' => 'ExecuteTimeOutConfig',
        'fileId' => 'FileId',
        'memoryResource' => 'MemoryResource',
        'name' => 'Name',
        'nodeDescription' => 'NodeDescription',
        'nodeOutputNameList' => 'NodeOutputNameList',
        'nodeStatus' => 'NodeStatus',
        'opsOwnerIdList' => 'OpsOwnerIdList',
        'paramList' => 'ParamList',
        'priority' => 'Priority',
        'prodHttpPath' => 'ProdHttpPath',
        'projectId' => 'ProjectId',
        'pythonModuleList' => 'PythonModuleList',
        'resourceGroupId' => 'ResourceGroupId',
        'resourceReferenceList' => 'ResourceReferenceList',
        'retryOnTimeoutEnable' => 'RetryOnTimeoutEnable',
        'schedulePeriod' => 'SchedulePeriod',
        'sparkClientInfo' => 'SparkClientInfo',
        'sparkDynamicResourceSwitch' => 'SparkDynamicResourceSwitch',
        'sparkResourceEffectScope' => 'SparkResourceEffectScope',
        'sparkSqlResourceConfigMap' => 'SparkSqlResourceConfigMap',
        'taskTagList' => 'TaskTagList',
        'taskType' => 'TaskType',
        'upStreamList' => 'UpStreamList',
        'validEndDate' => 'ValidEndDate',
        'validStartDate' => 'ValidStartDate',
    ];

    public function validate()
    {
        if (\is_array($this->conditionScheduleParamList)) {
            Model::validateArray($this->conditionScheduleParamList);
        }
        if (\is_array($this->contextParamList)) {
            Model::validateArray($this->contextParamList);
        }
        if (null !== $this->customScheduleConfig) {
            $this->customScheduleConfig->validate();
        }
        if (\is_array($this->developOwnerIdList)) {
            Model::validateArray($this->developOwnerIdList);
        }
        if (null !== $this->executeRerunConfig) {
            $this->executeRerunConfig->validate();
        }
        if (null !== $this->executeTimeOutConfig) {
            $this->executeTimeOutConfig->validate();
        }
        if (\is_array($this->nodeOutputNameList)) {
            Model::validateArray($this->nodeOutputNameList);
        }
        if (\is_array($this->opsOwnerIdList)) {
            Model::validateArray($this->opsOwnerIdList);
        }
        if (\is_array($this->paramList)) {
            Model::validateArray($this->paramList);
        }
        if (\is_array($this->pythonModuleList)) {
            Model::validateArray($this->pythonModuleList);
        }
        if (\is_array($this->resourceReferenceList)) {
            Model::validateArray($this->resourceReferenceList);
        }
        if (null !== $this->sparkClientInfo) {
            $this->sparkClientInfo->validate();
        }
        if (\is_array($this->taskTagList)) {
            Model::validateArray($this->taskTagList);
        }
        if (\is_array($this->upStreamList)) {
            Model::validateArray($this->upStreamList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->baseScheduleTemplateId) {
            $res['BaseScheduleTemplateId'] = $this->baseScheduleTemplateId;
        }

        if (null !== $this->code) {
            $res['Code'] = $this->code;
        }

        if (null !== $this->conditionScheduleEnable) {
            $res['ConditionScheduleEnable'] = $this->conditionScheduleEnable;
        }

        if (null !== $this->conditionScheduleParamList) {
            if (\is_array($this->conditionScheduleParamList)) {
                $res['ConditionScheduleParamList'] = [];
                $n1 = 0;
                foreach ($this->conditionScheduleParamList as $item1) {
                    $res['ConditionScheduleParamList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->conditionScheduleTemplateId) {
            $res['ConditionScheduleTemplateId'] = $this->conditionScheduleTemplateId;
        }

        if (null !== $this->contextParamList) {
            if (\is_array($this->contextParamList)) {
                $res['ContextParamList'] = [];
                $n1 = 0;
                foreach ($this->contextParamList as $item1) {
                    $res['ContextParamList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->cpuResource) {
            $res['CpuResource'] = $this->cpuResource;
        }

        if (null !== $this->cronExpression) {
            $res['CronExpression'] = $this->cronExpression;
        }

        if (null !== $this->customCronExpression) {
            $res['CustomCronExpression'] = $this->customCronExpression;
        }

        if (null !== $this->customScheduleConfig) {
            $res['CustomScheduleConfig'] = null !== $this->customScheduleConfig ? $this->customScheduleConfig->toArray($noStream) : $this->customScheduleConfig;
        }

        if (null !== $this->dataSourceCatalog) {
            $res['DataSourceCatalog'] = $this->dataSourceCatalog;
        }

        if (null !== $this->dataSourceId) {
            $res['DataSourceId'] = $this->dataSourceId;
        }

        if (null !== $this->dataSourceSchema) {
            $res['DataSourceSchema'] = $this->dataSourceSchema;
        }

        if (null !== $this->devHttpPath) {
            $res['DevHttpPath'] = $this->devHttpPath;
        }

        if (null !== $this->devResourceGroupId) {
            $res['DevResourceGroupId'] = $this->devResourceGroupId;
        }

        if (null !== $this->developOwnerIdList) {
            if (\is_array($this->developOwnerIdList)) {
                $res['DevelopOwnerIdList'] = [];
                $n1 = 0;
                foreach ($this->developOwnerIdList as $item1) {
                    $res['DevelopOwnerIdList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->engine) {
            $res['Engine'] = $this->engine;
        }

        if (null !== $this->executeRerunConfig) {
            $res['ExecuteRerunConfig'] = null !== $this->executeRerunConfig ? $this->executeRerunConfig->toArray($noStream) : $this->executeRerunConfig;
        }

        if (null !== $this->executeTimeOutConfig) {
            $res['ExecuteTimeOutConfig'] = null !== $this->executeTimeOutConfig ? $this->executeTimeOutConfig->toArray($noStream) : $this->executeTimeOutConfig;
        }

        if (null !== $this->fileId) {
            $res['FileId'] = $this->fileId;
        }

        if (null !== $this->memoryResource) {
            $res['MemoryResource'] = $this->memoryResource;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->nodeDescription) {
            $res['NodeDescription'] = $this->nodeDescription;
        }

        if (null !== $this->nodeOutputNameList) {
            if (\is_array($this->nodeOutputNameList)) {
                $res['NodeOutputNameList'] = [];
                $n1 = 0;
                foreach ($this->nodeOutputNameList as $item1) {
                    $res['NodeOutputNameList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->nodeStatus) {
            $res['NodeStatus'] = $this->nodeStatus;
        }

        if (null !== $this->opsOwnerIdList) {
            if (\is_array($this->opsOwnerIdList)) {
                $res['OpsOwnerIdList'] = [];
                $n1 = 0;
                foreach ($this->opsOwnerIdList as $item1) {
                    $res['OpsOwnerIdList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->paramList) {
            if (\is_array($this->paramList)) {
                $res['ParamList'] = [];
                $n1 = 0;
                foreach ($this->paramList as $item1) {
                    $res['ParamList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->priority) {
            $res['Priority'] = $this->priority;
        }

        if (null !== $this->prodHttpPath) {
            $res['ProdHttpPath'] = $this->prodHttpPath;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->pythonModuleList) {
            if (\is_array($this->pythonModuleList)) {
                $res['PythonModuleList'] = [];
                $n1 = 0;
                foreach ($this->pythonModuleList as $item1) {
                    $res['PythonModuleList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->resourceGroupId) {
            $res['ResourceGroupId'] = $this->resourceGroupId;
        }

        if (null !== $this->resourceReferenceList) {
            if (\is_array($this->resourceReferenceList)) {
                $res['ResourceReferenceList'] = [];
                $n1 = 0;
                foreach ($this->resourceReferenceList as $item1) {
                    $res['ResourceReferenceList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->retryOnTimeoutEnable) {
            $res['RetryOnTimeoutEnable'] = $this->retryOnTimeoutEnable;
        }

        if (null !== $this->schedulePeriod) {
            $res['SchedulePeriod'] = $this->schedulePeriod;
        }

        if (null !== $this->sparkClientInfo) {
            $res['SparkClientInfo'] = null !== $this->sparkClientInfo ? $this->sparkClientInfo->toArray($noStream) : $this->sparkClientInfo;
        }

        if (null !== $this->sparkDynamicResourceSwitch) {
            $res['SparkDynamicResourceSwitch'] = $this->sparkDynamicResourceSwitch;
        }

        if (null !== $this->sparkResourceEffectScope) {
            $res['SparkResourceEffectScope'] = $this->sparkResourceEffectScope;
        }

        if (null !== $this->sparkSqlResourceConfigMap) {
            $res['SparkSqlResourceConfigMap'] = $this->sparkSqlResourceConfigMap;
        }

        if (null !== $this->taskTagList) {
            if (\is_array($this->taskTagList)) {
                $res['TaskTagList'] = [];
                $n1 = 0;
                foreach ($this->taskTagList as $item1) {
                    $res['TaskTagList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->taskType) {
            $res['TaskType'] = $this->taskType;
        }

        if (null !== $this->upStreamList) {
            if (\is_array($this->upStreamList)) {
                $res['UpStreamList'] = [];
                $n1 = 0;
                foreach ($this->upStreamList as $item1) {
                    $res['UpStreamList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->validEndDate) {
            $res['ValidEndDate'] = $this->validEndDate;
        }

        if (null !== $this->validStartDate) {
            $res['ValidStartDate'] = $this->validStartDate;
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
        if (isset($map['BaseScheduleTemplateId'])) {
            $model->baseScheduleTemplateId = $map['BaseScheduleTemplateId'];
        }

        if (isset($map['Code'])) {
            $model->code = $map['Code'];
        }

        if (isset($map['ConditionScheduleEnable'])) {
            $model->conditionScheduleEnable = $map['ConditionScheduleEnable'];
        }

        if (isset($map['ConditionScheduleParamList'])) {
            if (!empty($map['ConditionScheduleParamList'])) {
                $model->conditionScheduleParamList = [];
                $n1 = 0;
                foreach ($map['ConditionScheduleParamList'] as $item1) {
                    $model->conditionScheduleParamList[$n1] = conditionScheduleParamList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ConditionScheduleTemplateId'])) {
            $model->conditionScheduleTemplateId = $map['ConditionScheduleTemplateId'];
        }

        if (isset($map['ContextParamList'])) {
            if (!empty($map['ContextParamList'])) {
                $model->contextParamList = [];
                $n1 = 0;
                foreach ($map['ContextParamList'] as $item1) {
                    $model->contextParamList[$n1] = contextParamList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['CpuResource'])) {
            $model->cpuResource = $map['CpuResource'];
        }

        if (isset($map['CronExpression'])) {
            $model->cronExpression = $map['CronExpression'];
        }

        if (isset($map['CustomCronExpression'])) {
            $model->customCronExpression = $map['CustomCronExpression'];
        }

        if (isset($map['CustomScheduleConfig'])) {
            $model->customScheduleConfig = customScheduleConfig::fromMap($map['CustomScheduleConfig']);
        }

        if (isset($map['DataSourceCatalog'])) {
            $model->dataSourceCatalog = $map['DataSourceCatalog'];
        }

        if (isset($map['DataSourceId'])) {
            $model->dataSourceId = $map['DataSourceId'];
        }

        if (isset($map['DataSourceSchema'])) {
            $model->dataSourceSchema = $map['DataSourceSchema'];
        }

        if (isset($map['DevHttpPath'])) {
            $model->devHttpPath = $map['DevHttpPath'];
        }

        if (isset($map['DevResourceGroupId'])) {
            $model->devResourceGroupId = $map['DevResourceGroupId'];
        }

        if (isset($map['DevelopOwnerIdList'])) {
            if (!empty($map['DevelopOwnerIdList'])) {
                $model->developOwnerIdList = [];
                $n1 = 0;
                foreach ($map['DevelopOwnerIdList'] as $item1) {
                    $model->developOwnerIdList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Engine'])) {
            $model->engine = $map['Engine'];
        }

        if (isset($map['ExecuteRerunConfig'])) {
            $model->executeRerunConfig = executeRerunConfig::fromMap($map['ExecuteRerunConfig']);
        }

        if (isset($map['ExecuteTimeOutConfig'])) {
            $model->executeTimeOutConfig = executeTimeOutConfig::fromMap($map['ExecuteTimeOutConfig']);
        }

        if (isset($map['FileId'])) {
            $model->fileId = $map['FileId'];
        }

        if (isset($map['MemoryResource'])) {
            $model->memoryResource = $map['MemoryResource'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['NodeDescription'])) {
            $model->nodeDescription = $map['NodeDescription'];
        }

        if (isset($map['NodeOutputNameList'])) {
            if (!empty($map['NodeOutputNameList'])) {
                $model->nodeOutputNameList = [];
                $n1 = 0;
                foreach ($map['NodeOutputNameList'] as $item1) {
                    $model->nodeOutputNameList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['NodeStatus'])) {
            $model->nodeStatus = $map['NodeStatus'];
        }

        if (isset($map['OpsOwnerIdList'])) {
            if (!empty($map['OpsOwnerIdList'])) {
                $model->opsOwnerIdList = [];
                $n1 = 0;
                foreach ($map['OpsOwnerIdList'] as $item1) {
                    $model->opsOwnerIdList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ParamList'])) {
            if (!empty($map['ParamList'])) {
                $model->paramList = [];
                $n1 = 0;
                foreach ($map['ParamList'] as $item1) {
                    $model->paramList[$n1] = paramList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Priority'])) {
            $model->priority = $map['Priority'];
        }

        if (isset($map['ProdHttpPath'])) {
            $model->prodHttpPath = $map['ProdHttpPath'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['PythonModuleList'])) {
            if (!empty($map['PythonModuleList'])) {
                $model->pythonModuleList = [];
                $n1 = 0;
                foreach ($map['PythonModuleList'] as $item1) {
                    $model->pythonModuleList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ResourceGroupId'])) {
            $model->resourceGroupId = $map['ResourceGroupId'];
        }

        if (isset($map['ResourceReferenceList'])) {
            if (!empty($map['ResourceReferenceList'])) {
                $model->resourceReferenceList = [];
                $n1 = 0;
                foreach ($map['ResourceReferenceList'] as $item1) {
                    $model->resourceReferenceList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['RetryOnTimeoutEnable'])) {
            $model->retryOnTimeoutEnable = $map['RetryOnTimeoutEnable'];
        }

        if (isset($map['SchedulePeriod'])) {
            $model->schedulePeriod = $map['SchedulePeriod'];
        }

        if (isset($map['SparkClientInfo'])) {
            $model->sparkClientInfo = sparkClientInfo::fromMap($map['SparkClientInfo']);
        }

        if (isset($map['SparkDynamicResourceSwitch'])) {
            $model->sparkDynamicResourceSwitch = $map['SparkDynamicResourceSwitch'];
        }

        if (isset($map['SparkResourceEffectScope'])) {
            $model->sparkResourceEffectScope = $map['SparkResourceEffectScope'];
        }

        if (isset($map['SparkSqlResourceConfigMap'])) {
            $model->sparkSqlResourceConfigMap = $map['SparkSqlResourceConfigMap'];
        }

        if (isset($map['TaskTagList'])) {
            if (!empty($map['TaskTagList'])) {
                $model->taskTagList = [];
                $n1 = 0;
                foreach ($map['TaskTagList'] as $item1) {
                    $model->taskTagList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['TaskType'])) {
            $model->taskType = $map['TaskType'];
        }

        if (isset($map['UpStreamList'])) {
            if (!empty($map['UpStreamList'])) {
                $model->upStreamList = [];
                $n1 = 0;
                foreach ($map['UpStreamList'] as $item1) {
                    $model->upStreamList[$n1] = upStreamList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ValidEndDate'])) {
            $model->validEndDate = $map['ValidEndDate'];
        }

        if (isset($map['ValidStartDate'])) {
            $model->validStartDate = $map['ValidStartDate'];
        }

        return $model;
    }
}
