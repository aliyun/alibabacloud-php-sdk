<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetSummaryTableResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetSummaryTableResponseBody\data\partitions;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetSummaryTableResponseBody\data\physicalColumns;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetSummaryTableResponseBody\data\primaryKeys;

class data extends Model
{
    /**
     * @var int
     */
    public $bizUnitId;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $devStatus;

    /**
     * @var int[]
     */
    public $dimIds;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $granularityDisplayName;

    /**
     * @var int
     */
    public $granularityId;

    /**
     * @var string
     */
    public $granularityName;

    /**
     * @var int
     */
    public $modelId;

    /**
     * @var int
     */
    public $modelLifecycle;

    /**
     * @var string
     */
    public $name;

    /**
     * @var partitions[]
     */
    public $partitions;

    /**
     * @var string
     */
    public $periodType;

    /**
     * @var physicalColumns[]
     */
    public $physicalColumns;

    /**
     * @var primaryKeys[]
     */
    public $primaryKeys;

    /**
     * @var int
     */
    public $projectId;
    protected $_name = [
        'bizUnitId' => 'BizUnitId',
        'description' => 'Description',
        'devStatus' => 'DevStatus',
        'dimIds' => 'DimIds',
        'displayName' => 'DisplayName',
        'granularityDisplayName' => 'GranularityDisplayName',
        'granularityId' => 'GranularityId',
        'granularityName' => 'GranularityName',
        'modelId' => 'ModelId',
        'modelLifecycle' => 'ModelLifecycle',
        'name' => 'Name',
        'partitions' => 'Partitions',
        'periodType' => 'PeriodType',
        'physicalColumns' => 'PhysicalColumns',
        'primaryKeys' => 'PrimaryKeys',
        'projectId' => 'ProjectId',
    ];

    public function validate()
    {
        if (\is_array($this->dimIds)) {
            Model::validateArray($this->dimIds);
        }
        if (\is_array($this->partitions)) {
            Model::validateArray($this->partitions);
        }
        if (\is_array($this->physicalColumns)) {
            Model::validateArray($this->physicalColumns);
        }
        if (\is_array($this->primaryKeys)) {
            Model::validateArray($this->primaryKeys);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizUnitId) {
            $res['BizUnitId'] = $this->bizUnitId;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->devStatus) {
            $res['DevStatus'] = $this->devStatus;
        }

        if (null !== $this->dimIds) {
            if (\is_array($this->dimIds)) {
                $res['DimIds'] = [];
                $n1 = 0;
                foreach ($this->dimIds as $item1) {
                    $res['DimIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->displayName) {
            $res['DisplayName'] = $this->displayName;
        }

        if (null !== $this->granularityDisplayName) {
            $res['GranularityDisplayName'] = $this->granularityDisplayName;
        }

        if (null !== $this->granularityId) {
            $res['GranularityId'] = $this->granularityId;
        }

        if (null !== $this->granularityName) {
            $res['GranularityName'] = $this->granularityName;
        }

        if (null !== $this->modelId) {
            $res['ModelId'] = $this->modelId;
        }

        if (null !== $this->modelLifecycle) {
            $res['ModelLifecycle'] = $this->modelLifecycle;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->partitions) {
            if (\is_array($this->partitions)) {
                $res['Partitions'] = [];
                $n1 = 0;
                foreach ($this->partitions as $item1) {
                    $res['Partitions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->periodType) {
            $res['PeriodType'] = $this->periodType;
        }

        if (null !== $this->physicalColumns) {
            if (\is_array($this->physicalColumns)) {
                $res['PhysicalColumns'] = [];
                $n1 = 0;
                foreach ($this->physicalColumns as $item1) {
                    $res['PhysicalColumns'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->primaryKeys) {
            if (\is_array($this->primaryKeys)) {
                $res['PrimaryKeys'] = [];
                $n1 = 0;
                foreach ($this->primaryKeys as $item1) {
                    $res['PrimaryKeys'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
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

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['DevStatus'])) {
            $model->devStatus = $map['DevStatus'];
        }

        if (isset($map['DimIds'])) {
            if (!empty($map['DimIds'])) {
                $model->dimIds = [];
                $n1 = 0;
                foreach ($map['DimIds'] as $item1) {
                    $model->dimIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['DisplayName'])) {
            $model->displayName = $map['DisplayName'];
        }

        if (isset($map['GranularityDisplayName'])) {
            $model->granularityDisplayName = $map['GranularityDisplayName'];
        }

        if (isset($map['GranularityId'])) {
            $model->granularityId = $map['GranularityId'];
        }

        if (isset($map['GranularityName'])) {
            $model->granularityName = $map['GranularityName'];
        }

        if (isset($map['ModelId'])) {
            $model->modelId = $map['ModelId'];
        }

        if (isset($map['ModelLifecycle'])) {
            $model->modelLifecycle = $map['ModelLifecycle'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Partitions'])) {
            if (!empty($map['Partitions'])) {
                $model->partitions = [];
                $n1 = 0;
                foreach ($map['Partitions'] as $item1) {
                    $model->partitions[$n1] = partitions::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['PeriodType'])) {
            $model->periodType = $map['PeriodType'];
        }

        if (isset($map['PhysicalColumns'])) {
            if (!empty($map['PhysicalColumns'])) {
                $model->physicalColumns = [];
                $n1 = 0;
                foreach ($map['PhysicalColumns'] as $item1) {
                    $model->physicalColumns[$n1] = physicalColumns::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['PrimaryKeys'])) {
            if (!empty($map['PrimaryKeys'])) {
                $model->primaryKeys = [];
                $n1 = 0;
                foreach ($map['PrimaryKeys'] as $item1) {
                    $model->primaryKeys[$n1] = primaryKeys::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        return $model;
    }
}
