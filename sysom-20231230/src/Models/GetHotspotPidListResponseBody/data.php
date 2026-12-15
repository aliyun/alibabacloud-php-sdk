<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SysOM\V20231230\Models\GetHotspotPidListResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $cgroup;

    /**
     * @var string[]
     */
    public $columns;

    /**
     * @var string
     */
    public $podScope;

    /**
     * @var string
     */
    public $table;

    /**
     * @var string[][]
     */
    public $values;
    protected $_name = [
        'cgroup' => 'cgroup',
        'columns' => 'columns',
        'podScope' => 'podScope',
        'table' => 'table',
        'values' => 'values',
    ];

    public function validate()
    {
        if (\is_array($this->columns)) {
            Model::validateArray($this->columns);
        }
        if (\is_array($this->values)) {
            Model::validateArray($this->values);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cgroup) {
            $res['cgroup'] = $this->cgroup;
        }

        if (null !== $this->columns) {
            if (\is_array($this->columns)) {
                $res['columns'] = [];
                $n1 = 0;
                foreach ($this->columns as $item1) {
                    $res['columns'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->podScope) {
            $res['podScope'] = $this->podScope;
        }

        if (null !== $this->table) {
            $res['table'] = $this->table;
        }

        if (null !== $this->values) {
            if (\is_array($this->values)) {
                $res['values'] = [];
                $n1 = 0;
                foreach ($this->values as $item1) {
                    if (\is_array($item1)) {
                        $res['values'][$n1] = [];
                        $n2 = 0;
                        foreach ($item1 as $item2) {
                            $res['values'][$n1][$n2] = $item2;
                            ++$n2;
                        }
                    }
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
        if (isset($map['cgroup'])) {
            $model->cgroup = $map['cgroup'];
        }

        if (isset($map['columns'])) {
            if (!empty($map['columns'])) {
                $model->columns = [];
                $n1 = 0;
                foreach ($map['columns'] as $item1) {
                    $model->columns[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['podScope'])) {
            $model->podScope = $map['podScope'];
        }

        if (isset($map['table'])) {
            $model->table = $map['table'];
        }

        if (isset($map['values'])) {
            if (!empty($map['values'])) {
                $model->values = [];
                $n1 = 0;
                foreach ($map['values'] as $item1) {
                    if (!empty($item1)) {
                        $model->values[$n1] = [];
                        $n2 = 0;
                        foreach ($item1 as $item2) {
                            $model->values[$n1][$n2] = $item2;
                            ++$n2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
