<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\PreviewTableResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\PreviewTableResponseBody\data\rows;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\PreviewTableResponseBody\data\tableColumnInfo;

class data extends Model
{
    /**
     * @var string
     */
    public $name;

    /**
     * @var rows[]
     */
    public $rows;

    /**
     * @var tableColumnInfo[]
     */
    public $tableColumnInfo;
    protected $_name = [
        'name' => 'name',
        'rows' => 'rows',
        'tableColumnInfo' => 'tableColumnInfo',
    ];

    public function validate()
    {
        if (\is_array($this->rows)) {
            Model::validateArray($this->rows);
        }
        if (\is_array($this->tableColumnInfo)) {
            Model::validateArray($this->tableColumnInfo);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->rows) {
            if (\is_array($this->rows)) {
                $res['rows'] = [];
                $n1 = 0;
                foreach ($this->rows as $item1) {
                    $res['rows'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->tableColumnInfo) {
            if (\is_array($this->tableColumnInfo)) {
                $res['tableColumnInfo'] = [];
                $n1 = 0;
                foreach ($this->tableColumnInfo as $item1) {
                    $res['tableColumnInfo'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['rows'])) {
            if (!empty($map['rows'])) {
                $model->rows = [];
                $n1 = 0;
                foreach ($map['rows'] as $item1) {
                    $model->rows[$n1] = rows::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['tableColumnInfo'])) {
            if (!empty($map['tableColumnInfo'])) {
                $model->tableColumnInfo = [];
                $n1 = 0;
                foreach ($map['tableColumnInfo'] as $item1) {
                    $model->tableColumnInfo[$n1] = tableColumnInfo::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
