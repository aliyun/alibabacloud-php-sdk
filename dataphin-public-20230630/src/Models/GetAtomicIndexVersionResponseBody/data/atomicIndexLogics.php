<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetAtomicIndexVersionResponseBody\data;

use AlibabaCloud\Dara\Model;

class atomicIndexLogics extends Model
{
    /**
     * @var int
     */
    public $atomIndexId;

    /**
     * @var string
     */
    public $atomIndexLogic;

    /**
     * @var string
     */
    public $atomIndexLogicByBizUnitAndName;

    /**
     * @var string
     */
    public $atomIndexLogicByName;

    /**
     * @var string
     */
    public $bizProcessTimeColumnName;

    /**
     * @var int
     */
    public $id;

    /**
     * @var bool
     */
    public $isAccSum;

    /**
     * @var int[]
     */
    public $logicSourceIds;

    /**
     * @var int
     */
    public $modelId;

    /**
     * @var string
     */
    public $modelName;

    /**
     * @var int
     */
    public $modelProjectId;

    /**
     * @var string
     */
    public $modelType;

    /**
     * @var int[]
     */
    public $parentAtomicIndexIds;

    /**
     * @var int
     */
    public $periodType;

    /**
     * @var string
     */
    public $sourcePathAttribute;

    /**
     * @var int
     */
    public $timeColumn;

    /**
     * @var string
     */
    public $timeColumnName;

    /**
     * @var string
     */
    public $timeFormat;

    /**
     * @var string[]
     */
    public $usedAttributes;

    /**
     * @var string[]
     */
    public $usedFields;
    protected $_name = [
        'atomIndexId' => 'AtomIndexId',
        'atomIndexLogic' => 'AtomIndexLogic',
        'atomIndexLogicByBizUnitAndName' => 'AtomIndexLogicByBizUnitAndName',
        'atomIndexLogicByName' => 'AtomIndexLogicByName',
        'bizProcessTimeColumnName' => 'BizProcessTimeColumnName',
        'id' => 'Id',
        'isAccSum' => 'IsAccSum',
        'logicSourceIds' => 'LogicSourceIds',
        'modelId' => 'ModelId',
        'modelName' => 'ModelName',
        'modelProjectId' => 'ModelProjectId',
        'modelType' => 'ModelType',
        'parentAtomicIndexIds' => 'ParentAtomicIndexIds',
        'periodType' => 'PeriodType',
        'sourcePathAttribute' => 'SourcePathAttribute',
        'timeColumn' => 'TimeColumn',
        'timeColumnName' => 'TimeColumnName',
        'timeFormat' => 'TimeFormat',
        'usedAttributes' => 'UsedAttributes',
        'usedFields' => 'UsedFields',
    ];

    public function validate()
    {
        if (\is_array($this->logicSourceIds)) {
            Model::validateArray($this->logicSourceIds);
        }
        if (\is_array($this->parentAtomicIndexIds)) {
            Model::validateArray($this->parentAtomicIndexIds);
        }
        if (\is_array($this->usedAttributes)) {
            Model::validateArray($this->usedAttributes);
        }
        if (\is_array($this->usedFields)) {
            Model::validateArray($this->usedFields);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->atomIndexId) {
            $res['AtomIndexId'] = $this->atomIndexId;
        }

        if (null !== $this->atomIndexLogic) {
            $res['AtomIndexLogic'] = $this->atomIndexLogic;
        }

        if (null !== $this->atomIndexLogicByBizUnitAndName) {
            $res['AtomIndexLogicByBizUnitAndName'] = $this->atomIndexLogicByBizUnitAndName;
        }

        if (null !== $this->atomIndexLogicByName) {
            $res['AtomIndexLogicByName'] = $this->atomIndexLogicByName;
        }

        if (null !== $this->bizProcessTimeColumnName) {
            $res['BizProcessTimeColumnName'] = $this->bizProcessTimeColumnName;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->isAccSum) {
            $res['IsAccSum'] = $this->isAccSum;
        }

        if (null !== $this->logicSourceIds) {
            if (\is_array($this->logicSourceIds)) {
                $res['LogicSourceIds'] = [];
                $n1 = 0;
                foreach ($this->logicSourceIds as $item1) {
                    $res['LogicSourceIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->modelId) {
            $res['ModelId'] = $this->modelId;
        }

        if (null !== $this->modelName) {
            $res['ModelName'] = $this->modelName;
        }

        if (null !== $this->modelProjectId) {
            $res['ModelProjectId'] = $this->modelProjectId;
        }

        if (null !== $this->modelType) {
            $res['ModelType'] = $this->modelType;
        }

        if (null !== $this->parentAtomicIndexIds) {
            if (\is_array($this->parentAtomicIndexIds)) {
                $res['ParentAtomicIndexIds'] = [];
                $n1 = 0;
                foreach ($this->parentAtomicIndexIds as $item1) {
                    $res['ParentAtomicIndexIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->periodType) {
            $res['PeriodType'] = $this->periodType;
        }

        if (null !== $this->sourcePathAttribute) {
            $res['SourcePathAttribute'] = $this->sourcePathAttribute;
        }

        if (null !== $this->timeColumn) {
            $res['TimeColumn'] = $this->timeColumn;
        }

        if (null !== $this->timeColumnName) {
            $res['TimeColumnName'] = $this->timeColumnName;
        }

        if (null !== $this->timeFormat) {
            $res['TimeFormat'] = $this->timeFormat;
        }

        if (null !== $this->usedAttributes) {
            if (\is_array($this->usedAttributes)) {
                $res['UsedAttributes'] = [];
                $n1 = 0;
                foreach ($this->usedAttributes as $item1) {
                    $res['UsedAttributes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->usedFields) {
            if (\is_array($this->usedFields)) {
                $res['UsedFields'] = [];
                $n1 = 0;
                foreach ($this->usedFields as $item1) {
                    $res['UsedFields'][$n1] = $item1;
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
        if (isset($map['AtomIndexId'])) {
            $model->atomIndexId = $map['AtomIndexId'];
        }

        if (isset($map['AtomIndexLogic'])) {
            $model->atomIndexLogic = $map['AtomIndexLogic'];
        }

        if (isset($map['AtomIndexLogicByBizUnitAndName'])) {
            $model->atomIndexLogicByBizUnitAndName = $map['AtomIndexLogicByBizUnitAndName'];
        }

        if (isset($map['AtomIndexLogicByName'])) {
            $model->atomIndexLogicByName = $map['AtomIndexLogicByName'];
        }

        if (isset($map['BizProcessTimeColumnName'])) {
            $model->bizProcessTimeColumnName = $map['BizProcessTimeColumnName'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['IsAccSum'])) {
            $model->isAccSum = $map['IsAccSum'];
        }

        if (isset($map['LogicSourceIds'])) {
            if (!empty($map['LogicSourceIds'])) {
                $model->logicSourceIds = [];
                $n1 = 0;
                foreach ($map['LogicSourceIds'] as $item1) {
                    $model->logicSourceIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ModelId'])) {
            $model->modelId = $map['ModelId'];
        }

        if (isset($map['ModelName'])) {
            $model->modelName = $map['ModelName'];
        }

        if (isset($map['ModelProjectId'])) {
            $model->modelProjectId = $map['ModelProjectId'];
        }

        if (isset($map['ModelType'])) {
            $model->modelType = $map['ModelType'];
        }

        if (isset($map['ParentAtomicIndexIds'])) {
            if (!empty($map['ParentAtomicIndexIds'])) {
                $model->parentAtomicIndexIds = [];
                $n1 = 0;
                foreach ($map['ParentAtomicIndexIds'] as $item1) {
                    $model->parentAtomicIndexIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['PeriodType'])) {
            $model->periodType = $map['PeriodType'];
        }

        if (isset($map['SourcePathAttribute'])) {
            $model->sourcePathAttribute = $map['SourcePathAttribute'];
        }

        if (isset($map['TimeColumn'])) {
            $model->timeColumn = $map['TimeColumn'];
        }

        if (isset($map['TimeColumnName'])) {
            $model->timeColumnName = $map['TimeColumnName'];
        }

        if (isset($map['TimeFormat'])) {
            $model->timeFormat = $map['TimeFormat'];
        }

        if (isset($map['UsedAttributes'])) {
            if (!empty($map['UsedAttributes'])) {
                $model->usedAttributes = [];
                $n1 = 0;
                foreach ($map['UsedAttributes'] as $item1) {
                    $model->usedAttributes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['UsedFields'])) {
            if (!empty($map['UsedFields'])) {
                $model->usedFields = [];
                $n1 = 0;
                foreach ($map['UsedFields'] as $item1) {
                    $model->usedFields[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
