<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentUserPermissionsResponseBody\data;

use AlibabaCloud\Dara\Model;

class rowColumnPermissions extends Model
{
    /**
     * @var string[]
     */
    public $allowedColumns;

    /**
     * @var string
     */
    public $databaseKey;

    /**
     * @var string[]
     */
    public $deniedColumns;

    /**
     * @var string
     */
    public $rowFilter;

    /**
     * @var string
     */
    public $tableName;
    protected $_name = [
        'allowedColumns' => 'AllowedColumns',
        'databaseKey' => 'DatabaseKey',
        'deniedColumns' => 'DeniedColumns',
        'rowFilter' => 'RowFilter',
        'tableName' => 'TableName',
    ];

    public function validate()
    {
        if (\is_array($this->allowedColumns)) {
            Model::validateArray($this->allowedColumns);
        }
        if (\is_array($this->deniedColumns)) {
            Model::validateArray($this->deniedColumns);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowedColumns) {
            if (\is_array($this->allowedColumns)) {
                $res['AllowedColumns'] = [];
                $n1 = 0;
                foreach ($this->allowedColumns as $item1) {
                    $res['AllowedColumns'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->databaseKey) {
            $res['DatabaseKey'] = $this->databaseKey;
        }

        if (null !== $this->deniedColumns) {
            if (\is_array($this->deniedColumns)) {
                $res['DeniedColumns'] = [];
                $n1 = 0;
                foreach ($this->deniedColumns as $item1) {
                    $res['DeniedColumns'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->rowFilter) {
            $res['RowFilter'] = $this->rowFilter;
        }

        if (null !== $this->tableName) {
            $res['TableName'] = $this->tableName;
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
        if (isset($map['AllowedColumns'])) {
            if (!empty($map['AllowedColumns'])) {
                $model->allowedColumns = [];
                $n1 = 0;
                foreach ($map['AllowedColumns'] as $item1) {
                    $model->allowedColumns[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['DatabaseKey'])) {
            $model->databaseKey = $map['DatabaseKey'];
        }

        if (isset($map['DeniedColumns'])) {
            if (!empty($map['DeniedColumns'])) {
                $model->deniedColumns = [];
                $n1 = 0;
                foreach ($map['DeniedColumns'] as $item1) {
                    $model->deniedColumns[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['RowFilter'])) {
            $model->rowFilter = $map['RowFilter'];
        }

        if (isset($map['TableName'])) {
            $model->tableName = $map['TableName'];
        }

        return $model;
    }
}
