<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BatchUpdateAppDatabaseRecordsRequest extends Model
{
    /**
     * @var string
     */
    public $bizId;

    /**
     * @var int[]
     */
    public $expectedRevisions;

    /**
     * @var mixed[][]
     */
    public $filters;

    /**
     * @var string[]
     */
    public $ids;

    /**
     * @var int
     */
    public $limit;

    /**
     * @var mixed[]
     */
    public $patch;

    /**
     * @var string
     */
    public $table;
    protected $_name = [
        'bizId' => 'BizId',
        'expectedRevisions' => 'ExpectedRevisions',
        'filters' => 'Filters',
        'ids' => 'Ids',
        'limit' => 'Limit',
        'patch' => 'Patch',
        'table' => 'Table',
    ];

    public function validate()
    {
        if (\is_array($this->expectedRevisions)) {
            Model::validateArray($this->expectedRevisions);
        }
        if (\is_array($this->filters)) {
            Model::validateArray($this->filters);
        }
        if (\is_array($this->ids)) {
            Model::validateArray($this->ids);
        }
        if (\is_array($this->patch)) {
            Model::validateArray($this->patch);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizId) {
            $res['BizId'] = $this->bizId;
        }

        if (null !== $this->expectedRevisions) {
            if (\is_array($this->expectedRevisions)) {
                $res['ExpectedRevisions'] = [];
                foreach ($this->expectedRevisions as $key1 => $value1) {
                    $res['ExpectedRevisions'][$key1] = $value1;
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

        if (null !== $this->ids) {
            if (\is_array($this->ids)) {
                $res['Ids'] = [];
                $n1 = 0;
                foreach ($this->ids as $item1) {
                    $res['Ids'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->limit) {
            $res['Limit'] = $this->limit;
        }

        if (null !== $this->patch) {
            if (\is_array($this->patch)) {
                $res['Patch'] = [];
                foreach ($this->patch as $key1 => $value1) {
                    $res['Patch'][$key1] = $value1;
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

        if (isset($map['ExpectedRevisions'])) {
            if (!empty($map['ExpectedRevisions'])) {
                $model->expectedRevisions = [];
                foreach ($map['ExpectedRevisions'] as $key1 => $value1) {
                    $model->expectedRevisions[$key1] = $value1;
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

        if (isset($map['Ids'])) {
            if (!empty($map['Ids'])) {
                $model->ids = [];
                $n1 = 0;
                foreach ($map['Ids'] as $item1) {
                    $model->ids[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Limit'])) {
            $model->limit = $map['Limit'];
        }

        if (isset($map['Patch'])) {
            if (!empty($map['Patch'])) {
                $model->patch = [];
                foreach ($map['Patch'] as $key1 => $value1) {
                    $model->patch[$key1] = $value1;
                }
            }
        }

        if (isset($map['Table'])) {
            $model->table = $map['Table'];
        }

        return $model;
    }
}
