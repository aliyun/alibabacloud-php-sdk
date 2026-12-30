<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListInstancesResponseBody\pageResult\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListInstancesResponseBody\pageResult\data\nodeInfo\briefResourceGroupDto;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListInstancesResponseBody\pageResult\data\nodeInfo\configBriefResourceGroupDto;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListInstancesResponseBody\pageResult\data\nodeInfo\creator;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListInstancesResponseBody\pageResult\data\nodeInfo\directoryConfig;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListInstancesResponseBody\pageResult\data\nodeInfo\modifier;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListInstancesResponseBody\pageResult\data\nodeInfo\nodeTaskTagList;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListInstancesResponseBody\pageResult\data\nodeInfo\ownerList;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ListInstancesResponseBody\pageResult\data\nodeInfo\projectDTO;

class nodeInfo extends Model
{
    /**
     * @var int
     */
    public $bizUnitId;

    /**
     * @var string
     */
    public $bizUnitName;

    /**
     * @var briefResourceGroupDto
     */
    public $briefResourceGroupDto;

    /**
     * @var configBriefResourceGroupDto
     */
    public $configBriefResourceGroupDto;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var creator
     */
    public $creator;

    /**
     * @var string
     */
    public $description;

    /**
     * @var directoryConfig
     */
    public $directoryConfig;

    /**
     * @var bool
     */
    public $dryRun;

    /**
     * @var string
     */
    public $from;

    /**
     * @var bool
     */
    public $hasDev;

    /**
     * @var bool
     */
    public $hasProd;

    /**
     * @var string
     */
    public $httpPath;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $lastModifiedTime;

    /**
     * @var modifier
     */
    public $modifier;

    /**
     * @var string
     */
    public $name;

    /**
     * @var nodeTaskTagList[]
     */
    public $nodeTaskTagList;

    /**
     * @var string[]
     */
    public $outputTables;

    /**
     * @var ownerList[]
     */
    public $ownerList;

    /**
     * @var string[]
     */
    public $priorityList;

    /**
     * @var string[]
     */
    public $processWays;

    /**
     * @var projectDTO
     */
    public $projectDTO;

    /**
     * @var string[]
     */
    public $resourceGroupList;

    /**
     * @var bool
     */
    public $schedulePaused;

    /**
     * @var string[]
     */
    public $schedulePeriodList;

    /**
     * @var string[]
     */
    public $sourceSystems;

    /**
     * @var string
     */
    public $subDetailType;

    /**
     * @var string
     */
    public $tag;

    /**
     * @var string
     */
    public $taskGroup;

    /**
     * @var int[]
     */
    public $taskTagIdList;

    /**
     * @var int
     */
    public $tenant;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'bizUnitId' => 'BizUnitId',
        'bizUnitName' => 'BizUnitName',
        'briefResourceGroupDto' => 'BriefResourceGroupDto',
        'configBriefResourceGroupDto' => 'ConfigBriefResourceGroupDto',
        'createTime' => 'CreateTime',
        'creator' => 'Creator',
        'description' => 'Description',
        'directoryConfig' => 'DirectoryConfig',
        'dryRun' => 'DryRun',
        'from' => 'From',
        'hasDev' => 'HasDev',
        'hasProd' => 'HasProd',
        'httpPath' => 'HttpPath',
        'id' => 'Id',
        'lastModifiedTime' => 'LastModifiedTime',
        'modifier' => 'Modifier',
        'name' => 'Name',
        'nodeTaskTagList' => 'NodeTaskTagList',
        'outputTables' => 'OutputTables',
        'ownerList' => 'OwnerList',
        'priorityList' => 'PriorityList',
        'processWays' => 'ProcessWays',
        'projectDTO' => 'ProjectDTO',
        'resourceGroupList' => 'ResourceGroupList',
        'schedulePaused' => 'SchedulePaused',
        'schedulePeriodList' => 'SchedulePeriodList',
        'sourceSystems' => 'SourceSystems',
        'subDetailType' => 'SubDetailType',
        'tag' => 'Tag',
        'taskGroup' => 'TaskGroup',
        'taskTagIdList' => 'TaskTagIdList',
        'tenant' => 'Tenant',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (null !== $this->briefResourceGroupDto) {
            $this->briefResourceGroupDto->validate();
        }
        if (null !== $this->configBriefResourceGroupDto) {
            $this->configBriefResourceGroupDto->validate();
        }
        if (null !== $this->creator) {
            $this->creator->validate();
        }
        if (null !== $this->directoryConfig) {
            $this->directoryConfig->validate();
        }
        if (null !== $this->modifier) {
            $this->modifier->validate();
        }
        if (\is_array($this->nodeTaskTagList)) {
            Model::validateArray($this->nodeTaskTagList);
        }
        if (\is_array($this->outputTables)) {
            Model::validateArray($this->outputTables);
        }
        if (\is_array($this->ownerList)) {
            Model::validateArray($this->ownerList);
        }
        if (\is_array($this->priorityList)) {
            Model::validateArray($this->priorityList);
        }
        if (\is_array($this->processWays)) {
            Model::validateArray($this->processWays);
        }
        if (null !== $this->projectDTO) {
            $this->projectDTO->validate();
        }
        if (\is_array($this->resourceGroupList)) {
            Model::validateArray($this->resourceGroupList);
        }
        if (\is_array($this->schedulePeriodList)) {
            Model::validateArray($this->schedulePeriodList);
        }
        if (\is_array($this->sourceSystems)) {
            Model::validateArray($this->sourceSystems);
        }
        if (\is_array($this->taskTagIdList)) {
            Model::validateArray($this->taskTagIdList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizUnitId) {
            $res['BizUnitId'] = $this->bizUnitId;
        }

        if (null !== $this->bizUnitName) {
            $res['BizUnitName'] = $this->bizUnitName;
        }

        if (null !== $this->briefResourceGroupDto) {
            $res['BriefResourceGroupDto'] = null !== $this->briefResourceGroupDto ? $this->briefResourceGroupDto->toArray($noStream) : $this->briefResourceGroupDto;
        }

        if (null !== $this->configBriefResourceGroupDto) {
            $res['ConfigBriefResourceGroupDto'] = null !== $this->configBriefResourceGroupDto ? $this->configBriefResourceGroupDto->toArray($noStream) : $this->configBriefResourceGroupDto;
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->creator) {
            $res['Creator'] = null !== $this->creator ? $this->creator->toArray($noStream) : $this->creator;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->directoryConfig) {
            $res['DirectoryConfig'] = null !== $this->directoryConfig ? $this->directoryConfig->toArray($noStream) : $this->directoryConfig;
        }

        if (null !== $this->dryRun) {
            $res['DryRun'] = $this->dryRun;
        }

        if (null !== $this->from) {
            $res['From'] = $this->from;
        }

        if (null !== $this->hasDev) {
            $res['HasDev'] = $this->hasDev;
        }

        if (null !== $this->hasProd) {
            $res['HasProd'] = $this->hasProd;
        }

        if (null !== $this->httpPath) {
            $res['HttpPath'] = $this->httpPath;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->lastModifiedTime) {
            $res['LastModifiedTime'] = $this->lastModifiedTime;
        }

        if (null !== $this->modifier) {
            $res['Modifier'] = null !== $this->modifier ? $this->modifier->toArray($noStream) : $this->modifier;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->nodeTaskTagList) {
            if (\is_array($this->nodeTaskTagList)) {
                $res['NodeTaskTagList'] = [];
                $n1 = 0;
                foreach ($this->nodeTaskTagList as $item1) {
                    $res['NodeTaskTagList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->outputTables) {
            if (\is_array($this->outputTables)) {
                $res['OutputTables'] = [];
                $n1 = 0;
                foreach ($this->outputTables as $item1) {
                    $res['OutputTables'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->ownerList) {
            if (\is_array($this->ownerList)) {
                $res['OwnerList'] = [];
                $n1 = 0;
                foreach ($this->ownerList as $item1) {
                    $res['OwnerList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->priorityList) {
            if (\is_array($this->priorityList)) {
                $res['PriorityList'] = [];
                $n1 = 0;
                foreach ($this->priorityList as $item1) {
                    $res['PriorityList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->processWays) {
            if (\is_array($this->processWays)) {
                $res['ProcessWays'] = [];
                $n1 = 0;
                foreach ($this->processWays as $item1) {
                    $res['ProcessWays'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->projectDTO) {
            $res['ProjectDTO'] = null !== $this->projectDTO ? $this->projectDTO->toArray($noStream) : $this->projectDTO;
        }

        if (null !== $this->resourceGroupList) {
            if (\is_array($this->resourceGroupList)) {
                $res['ResourceGroupList'] = [];
                $n1 = 0;
                foreach ($this->resourceGroupList as $item1) {
                    $res['ResourceGroupList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->schedulePaused) {
            $res['SchedulePaused'] = $this->schedulePaused;
        }

        if (null !== $this->schedulePeriodList) {
            if (\is_array($this->schedulePeriodList)) {
                $res['SchedulePeriodList'] = [];
                $n1 = 0;
                foreach ($this->schedulePeriodList as $item1) {
                    $res['SchedulePeriodList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->sourceSystems) {
            if (\is_array($this->sourceSystems)) {
                $res['SourceSystems'] = [];
                $n1 = 0;
                foreach ($this->sourceSystems as $item1) {
                    $res['SourceSystems'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->subDetailType) {
            $res['SubDetailType'] = $this->subDetailType;
        }

        if (null !== $this->tag) {
            $res['Tag'] = $this->tag;
        }

        if (null !== $this->taskGroup) {
            $res['TaskGroup'] = $this->taskGroup;
        }

        if (null !== $this->taskTagIdList) {
            if (\is_array($this->taskTagIdList)) {
                $res['TaskTagIdList'] = [];
                $n1 = 0;
                foreach ($this->taskTagIdList as $item1) {
                    $res['TaskTagIdList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->tenant) {
            $res['Tenant'] = $this->tenant;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['BizUnitId'])) {
            $model->bizUnitId = $map['BizUnitId'];
        }

        if (isset($map['BizUnitName'])) {
            $model->bizUnitName = $map['BizUnitName'];
        }

        if (isset($map['BriefResourceGroupDto'])) {
            $model->briefResourceGroupDto = briefResourceGroupDto::fromMap($map['BriefResourceGroupDto']);
        }

        if (isset($map['ConfigBriefResourceGroupDto'])) {
            $model->configBriefResourceGroupDto = configBriefResourceGroupDto::fromMap($map['ConfigBriefResourceGroupDto']);
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['Creator'])) {
            $model->creator = creator::fromMap($map['Creator']);
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['DirectoryConfig'])) {
            $model->directoryConfig = directoryConfig::fromMap($map['DirectoryConfig']);
        }

        if (isset($map['DryRun'])) {
            $model->dryRun = $map['DryRun'];
        }

        if (isset($map['From'])) {
            $model->from = $map['From'];
        }

        if (isset($map['HasDev'])) {
            $model->hasDev = $map['HasDev'];
        }

        if (isset($map['HasProd'])) {
            $model->hasProd = $map['HasProd'];
        }

        if (isset($map['HttpPath'])) {
            $model->httpPath = $map['HttpPath'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['LastModifiedTime'])) {
            $model->lastModifiedTime = $map['LastModifiedTime'];
        }

        if (isset($map['Modifier'])) {
            $model->modifier = modifier::fromMap($map['Modifier']);
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['NodeTaskTagList'])) {
            if (!empty($map['NodeTaskTagList'])) {
                $model->nodeTaskTagList = [];
                $n1 = 0;
                foreach ($map['NodeTaskTagList'] as $item1) {
                    $model->nodeTaskTagList[$n1] = nodeTaskTagList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['OutputTables'])) {
            if (!empty($map['OutputTables'])) {
                $model->outputTables = [];
                $n1 = 0;
                foreach ($map['OutputTables'] as $item1) {
                    $model->outputTables[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['OwnerList'])) {
            if (!empty($map['OwnerList'])) {
                $model->ownerList = [];
                $n1 = 0;
                foreach ($map['OwnerList'] as $item1) {
                    $model->ownerList[$n1] = ownerList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['PriorityList'])) {
            if (!empty($map['PriorityList'])) {
                $model->priorityList = [];
                $n1 = 0;
                foreach ($map['PriorityList'] as $item1) {
                    $model->priorityList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ProcessWays'])) {
            if (!empty($map['ProcessWays'])) {
                $model->processWays = [];
                $n1 = 0;
                foreach ($map['ProcessWays'] as $item1) {
                    $model->processWays[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ProjectDTO'])) {
            $model->projectDTO = projectDTO::fromMap($map['ProjectDTO']);
        }

        if (isset($map['ResourceGroupList'])) {
            if (!empty($map['ResourceGroupList'])) {
                $model->resourceGroupList = [];
                $n1 = 0;
                foreach ($map['ResourceGroupList'] as $item1) {
                    $model->resourceGroupList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SchedulePaused'])) {
            $model->schedulePaused = $map['SchedulePaused'];
        }

        if (isset($map['SchedulePeriodList'])) {
            if (!empty($map['SchedulePeriodList'])) {
                $model->schedulePeriodList = [];
                $n1 = 0;
                foreach ($map['SchedulePeriodList'] as $item1) {
                    $model->schedulePeriodList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SourceSystems'])) {
            if (!empty($map['SourceSystems'])) {
                $model->sourceSystems = [];
                $n1 = 0;
                foreach ($map['SourceSystems'] as $item1) {
                    $model->sourceSystems[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SubDetailType'])) {
            $model->subDetailType = $map['SubDetailType'];
        }

        if (isset($map['Tag'])) {
            $model->tag = $map['Tag'];
        }

        if (isset($map['TaskGroup'])) {
            $model->taskGroup = $map['TaskGroup'];
        }

        if (isset($map['TaskTagIdList'])) {
            if (!empty($map['TaskTagIdList'])) {
                $model->taskTagIdList = [];
                $n1 = 0;
                foreach ($map['TaskTagIdList'] as $item1) {
                    $model->taskTagIdList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Tenant'])) {
            $model->tenant = $map['Tenant'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
