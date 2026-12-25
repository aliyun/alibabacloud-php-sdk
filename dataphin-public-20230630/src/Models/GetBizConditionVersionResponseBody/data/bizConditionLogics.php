<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetBizConditionVersionResponseBody\data;

use AlibabaCloud\Dara\Model;

class bizConditionLogics extends Model
{
    /**
     * @var string
     */
    public $adjunctWordLogic;

    /**
     * @var string
     */
    public $adjunctWordLogicId;

    /**
     * @var int
     */
    public $bizConditionId;

    /**
     * @var string
     */
    public $bizConditionLogicTreeJson;

    /**
     * @var int
     */
    public $id;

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
    public $parentBizConditionIds;

    /**
     * @var int
     */
    public $periodType;

    /**
     * @var string
     */
    public $sourcePathAttribute;

    /**
     * @var string[]
     */
    public $usedAttributes;

    /**
     * @var string[]
     */
    public $usedFields;
    protected $_name = [
        'adjunctWordLogic' => 'AdjunctWordLogic',
        'adjunctWordLogicId' => 'AdjunctWordLogicId',
        'bizConditionId' => 'BizConditionId',
        'bizConditionLogicTreeJson' => 'BizConditionLogicTreeJson',
        'id' => 'Id',
        'logicSourceIds' => 'LogicSourceIds',
        'modelId' => 'ModelId',
        'modelName' => 'ModelName',
        'modelProjectId' => 'ModelProjectId',
        'modelType' => 'ModelType',
        'parentBizConditionIds' => 'ParentBizConditionIds',
        'periodType' => 'PeriodType',
        'sourcePathAttribute' => 'SourcePathAttribute',
        'usedAttributes' => 'UsedAttributes',
        'usedFields' => 'UsedFields',
    ];

    public function validate()
    {
        if (\is_array($this->logicSourceIds)) {
            Model::validateArray($this->logicSourceIds);
        }
        if (\is_array($this->parentBizConditionIds)) {
            Model::validateArray($this->parentBizConditionIds);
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
        if (null !== $this->adjunctWordLogic) {
            $res['AdjunctWordLogic'] = $this->adjunctWordLogic;
        }

        if (null !== $this->adjunctWordLogicId) {
            $res['AdjunctWordLogicId'] = $this->adjunctWordLogicId;
        }

        if (null !== $this->bizConditionId) {
            $res['BizConditionId'] = $this->bizConditionId;
        }

        if (null !== $this->bizConditionLogicTreeJson) {
            $res['BizConditionLogicTreeJson'] = $this->bizConditionLogicTreeJson;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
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

        if (null !== $this->parentBizConditionIds) {
            if (\is_array($this->parentBizConditionIds)) {
                $res['ParentBizConditionIds'] = [];
                $n1 = 0;
                foreach ($this->parentBizConditionIds as $item1) {
                    $res['ParentBizConditionIds'][$n1] = $item1;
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
        if (isset($map['AdjunctWordLogic'])) {
            $model->adjunctWordLogic = $map['AdjunctWordLogic'];
        }

        if (isset($map['AdjunctWordLogicId'])) {
            $model->adjunctWordLogicId = $map['AdjunctWordLogicId'];
        }

        if (isset($map['BizConditionId'])) {
            $model->bizConditionId = $map['BizConditionId'];
        }

        if (isset($map['BizConditionLogicTreeJson'])) {
            $model->bizConditionLogicTreeJson = $map['BizConditionLogicTreeJson'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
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

        if (isset($map['ParentBizConditionIds'])) {
            if (!empty($map['ParentBizConditionIds'])) {
                $model->parentBizConditionIds = [];
                $n1 = 0;
                foreach ($map['ParentBizConditionIds'] as $item1) {
                    $model->parentBizConditionIds[$n1] = $item1;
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
