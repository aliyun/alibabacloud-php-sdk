<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class AggregateAppDatabaseRecordsRequest extends Model
{
    /**
     * @var string
     */
    public $bizId;

    /**
     * @var string
     */
    public $distinctField;

    /**
     * @var mixed[][]
     */
    public $filters;

    /**
     * @var string[]
     */
    public $groupBy;

    /**
     * @var bool
     */
    public $includeDeleted;

    /**
     * @var int
     */
    public $limit;

    /**
     * @var mixed[][]
     */
    public $metrics;

    /**
     * @var string
     */
    public $mode;

    /**
     * @var string
     */
    public $table;
    protected $_name = [
        'bizId' => 'BizId',
        'distinctField' => 'DistinctField',
        'filters' => 'Filters',
        'groupBy' => 'GroupBy',
        'includeDeleted' => 'IncludeDeleted',
        'limit' => 'Limit',
        'metrics' => 'Metrics',
        'mode' => 'Mode',
        'table' => 'Table',
    ];

    public function validate()
    {
        if (\is_array($this->filters)) {
            Model::validateArray($this->filters);
        }
        if (\is_array($this->groupBy)) {
            Model::validateArray($this->groupBy);
        }
        if (\is_array($this->metrics)) {
            Model::validateArray($this->metrics);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizId) {
            $res['BizId'] = $this->bizId;
        }

        if (null !== $this->distinctField) {
            $res['DistinctField'] = $this->distinctField;
        }

        if (null !== $this->filters) {
            if (\is_array($this->filters)) {
                $res['Filters'] = [];
                $n1 = 0;
                foreach ($this->filters as $item1) {
                    if (\is_array($item1)) {
                        $res['Filters'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['Filters'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (null !== $this->groupBy) {
            if (\is_array($this->groupBy)) {
                $res['GroupBy'] = [];
                $n1 = 0;
                foreach ($this->groupBy as $item1) {
                    $res['GroupBy'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->includeDeleted) {
            $res['IncludeDeleted'] = $this->includeDeleted;
        }

        if (null !== $this->limit) {
            $res['Limit'] = $this->limit;
        }

        if (null !== $this->metrics) {
            if (\is_array($this->metrics)) {
                $res['Metrics'] = [];
                $n1 = 0;
                foreach ($this->metrics as $item1) {
                    if (\is_array($item1)) {
                        $res['Metrics'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['Metrics'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (null !== $this->mode) {
            $res['Mode'] = $this->mode;
        }

        if (null !== $this->table) {
            $res['Table'] = $this->table;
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
        if (isset($map['BizId'])) {
            $model->bizId = $map['BizId'];
        }

        if (isset($map['DistinctField'])) {
            $model->distinctField = $map['DistinctField'];
        }

        if (isset($map['Filters'])) {
            if (!empty($map['Filters'])) {
                $model->filters = [];
                $n1 = 0;
                foreach ($map['Filters'] as $item1) {
                    if (!empty($item1)) {
                        $model->filters[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->filters[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (isset($map['GroupBy'])) {
            if (!empty($map['GroupBy'])) {
                $model->groupBy = [];
                $n1 = 0;
                foreach ($map['GroupBy'] as $item1) {
                    $model->groupBy[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['IncludeDeleted'])) {
            $model->includeDeleted = $map['IncludeDeleted'];
        }

        if (isset($map['Limit'])) {
            $model->limit = $map['Limit'];
        }

        if (isset($map['Metrics'])) {
            if (!empty($map['Metrics'])) {
                $model->metrics = [];
                $n1 = 0;
                foreach ($map['Metrics'] as $item1) {
                    if (!empty($item1)) {
                        $model->metrics[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->metrics[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (isset($map['Mode'])) {
            $model->mode = $map['Mode'];
        }

        if (isset($map['Table'])) {
            $model->table = $map['Table'];
        }

        return $model;
    }
}
