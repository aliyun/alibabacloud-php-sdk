<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class QueryAppDatabaseRecordsRequest extends Model
{
    /**
     * @var string
     */
    public $bizId;

    /**
     * @var mixed[]
     */
    public $cursor;

    /**
     * @var mixed[][]
     */
    public $filters;

    /**
     * @var string[]
     */
    public $include;

    /**
     * @var bool
     */
    public $includeDeleted;

    /**
     * @var bool
     */
    public $includeDeletedChildren;

    /**
     * @var bool
     */
    public $needTotal;

    /**
     * @var mixed[][]
     */
    public $orderBy;

    /**
     * @var int
     */
    public $page;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $paginationMode;

    /**
     * @var string[]
     */
    public $select;

    /**
     * @var string
     */
    public $table;
    protected $_name = [
        'bizId' => 'BizId',
        'cursor' => 'Cursor',
        'filters' => 'Filters',
        'include' => 'Include',
        'includeDeleted' => 'IncludeDeleted',
        'includeDeletedChildren' => 'IncludeDeletedChildren',
        'needTotal' => 'NeedTotal',
        'orderBy' => 'OrderBy',
        'page' => 'Page',
        'pageSize' => 'PageSize',
        'paginationMode' => 'PaginationMode',
        'select' => 'Select',
        'table' => 'Table',
    ];

    public function validate()
    {
        if (\is_array($this->cursor)) {
            Model::validateArray($this->cursor);
        }
        if (\is_array($this->filters)) {
            Model::validateArray($this->filters);
        }
        if (\is_array($this->include)) {
            Model::validateArray($this->include);
        }
        if (\is_array($this->orderBy)) {
            Model::validateArray($this->orderBy);
        }
        if (\is_array($this->select)) {
            Model::validateArray($this->select);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizId) {
            $res['BizId'] = $this->bizId;
        }

        if (null !== $this->cursor) {
            if (\is_array($this->cursor)) {
                $res['Cursor'] = [];
                foreach ($this->cursor as $key1 => $value1) {
                    $res['Cursor'][$key1] = $value1;
                }
            }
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

        if (null !== $this->include) {
            if (\is_array($this->include)) {
                $res['Include'] = [];
                $n1 = 0;
                foreach ($this->include as $item1) {
                    $res['Include'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->includeDeleted) {
            $res['IncludeDeleted'] = $this->includeDeleted;
        }

        if (null !== $this->includeDeletedChildren) {
            $res['IncludeDeletedChildren'] = $this->includeDeletedChildren;
        }

        if (null !== $this->needTotal) {
            $res['NeedTotal'] = $this->needTotal;
        }

        if (null !== $this->orderBy) {
            if (\is_array($this->orderBy)) {
                $res['OrderBy'] = [];
                $n1 = 0;
                foreach ($this->orderBy as $item1) {
                    if (\is_array($item1)) {
                        $res['OrderBy'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['OrderBy'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (null !== $this->page) {
            $res['Page'] = $this->page;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->paginationMode) {
            $res['PaginationMode'] = $this->paginationMode;
        }

        if (null !== $this->select) {
            if (\is_array($this->select)) {
                $res['Select'] = [];
                $n1 = 0;
                foreach ($this->select as $item1) {
                    $res['Select'][$n1] = $item1;
                    ++$n1;
                }
            }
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

        if (isset($map['Cursor'])) {
            if (!empty($map['Cursor'])) {
                $model->cursor = [];
                foreach ($map['Cursor'] as $key1 => $value1) {
                    $model->cursor[$key1] = $value1;
                }
            }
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

        if (isset($map['Include'])) {
            if (!empty($map['Include'])) {
                $model->include = [];
                $n1 = 0;
                foreach ($map['Include'] as $item1) {
                    $model->include[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['IncludeDeleted'])) {
            $model->includeDeleted = $map['IncludeDeleted'];
        }

        if (isset($map['IncludeDeletedChildren'])) {
            $model->includeDeletedChildren = $map['IncludeDeletedChildren'];
        }

        if (isset($map['NeedTotal'])) {
            $model->needTotal = $map['NeedTotal'];
        }

        if (isset($map['OrderBy'])) {
            if (!empty($map['OrderBy'])) {
                $model->orderBy = [];
                $n1 = 0;
                foreach ($map['OrderBy'] as $item1) {
                    if (!empty($item1)) {
                        $model->orderBy[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->orderBy[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (isset($map['Page'])) {
            $model->page = $map['Page'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['PaginationMode'])) {
            $model->paginationMode = $map['PaginationMode'];
        }

        if (isset($map['Select'])) {
            if (!empty($map['Select'])) {
                $model->select = [];
                $n1 = 0;
                foreach ($map['Select'] as $item1) {
                    $model->select[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Table'])) {
            $model->table = $map['Table'];
        }

        return $model;
    }
}
