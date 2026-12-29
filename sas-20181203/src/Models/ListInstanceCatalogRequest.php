<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class ListInstanceCatalogRequest extends Model
{
    /**
     * @var bool
     */
    public $allType;

    /**
     * @var string
     */
    public $lang;

    /**
     * @var bool
     */
    public $onlyCustom;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var int[]
     */
    public $requirementIds;

    /**
     * @var int
     */
    public $resourceDirectoryAccountId;

    /**
     * @var int[]
     */
    public $standardIds;

    /**
     * @var string[]
     */
    public $taskSources;

    /**
     * @var string[]
     */
    public $types;
    protected $_name = [
        'allType' => 'AllType',
        'lang' => 'Lang',
        'onlyCustom' => 'OnlyCustom',
        'regionId' => 'RegionId',
        'requirementIds' => 'RequirementIds',
        'resourceDirectoryAccountId' => 'ResourceDirectoryAccountId',
        'standardIds' => 'StandardIds',
        'taskSources' => 'TaskSources',
        'types' => 'Types',
    ];

    public function validate()
    {
        if (\is_array($this->requirementIds)) {
            Model::validateArray($this->requirementIds);
        }
        if (\is_array($this->standardIds)) {
            Model::validateArray($this->standardIds);
        }
        if (\is_array($this->taskSources)) {
            Model::validateArray($this->taskSources);
        }
        if (\is_array($this->types)) {
            Model::validateArray($this->types);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allType) {
            $res['AllType'] = $this->allType;
        }

        if (null !== $this->lang) {
            $res['Lang'] = $this->lang;
        }

        if (null !== $this->onlyCustom) {
            $res['OnlyCustom'] = $this->onlyCustom;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->requirementIds) {
            if (\is_array($this->requirementIds)) {
                $res['RequirementIds'] = [];
                $n1 = 0;
                foreach ($this->requirementIds as $item1) {
                    $res['RequirementIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->resourceDirectoryAccountId) {
            $res['ResourceDirectoryAccountId'] = $this->resourceDirectoryAccountId;
        }

        if (null !== $this->standardIds) {
            if (\is_array($this->standardIds)) {
                $res['StandardIds'] = [];
                $n1 = 0;
                foreach ($this->standardIds as $item1) {
                    $res['StandardIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->taskSources) {
            if (\is_array($this->taskSources)) {
                $res['TaskSources'] = [];
                $n1 = 0;
                foreach ($this->taskSources as $item1) {
                    $res['TaskSources'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->types) {
            if (\is_array($this->types)) {
                $res['Types'] = [];
                $n1 = 0;
                foreach ($this->types as $item1) {
                    $res['Types'][$n1] = $item1;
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
        if (isset($map['AllType'])) {
            $model->allType = $map['AllType'];
        }

        if (isset($map['Lang'])) {
            $model->lang = $map['Lang'];
        }

        if (isset($map['OnlyCustom'])) {
            $model->onlyCustom = $map['OnlyCustom'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['RequirementIds'])) {
            if (!empty($map['RequirementIds'])) {
                $model->requirementIds = [];
                $n1 = 0;
                foreach ($map['RequirementIds'] as $item1) {
                    $model->requirementIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ResourceDirectoryAccountId'])) {
            $model->resourceDirectoryAccountId = $map['ResourceDirectoryAccountId'];
        }

        if (isset($map['StandardIds'])) {
            if (!empty($map['StandardIds'])) {
                $model->standardIds = [];
                $n1 = 0;
                foreach ($map['StandardIds'] as $item1) {
                    $model->standardIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['TaskSources'])) {
            if (!empty($map['TaskSources'])) {
                $model->taskSources = [];
                $n1 = 0;
                foreach ($map['TaskSources'] as $item1) {
                    $model->taskSources[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Types'])) {
            if (!empty($map['Types'])) {
                $model->types = [];
                $n1 = 0;
                foreach ($map['Types'] as $item1) {
                    $model->types[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
