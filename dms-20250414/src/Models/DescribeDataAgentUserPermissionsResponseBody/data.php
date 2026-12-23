<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentUserPermissionsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentUserPermissionsResponseBody\data\rowColumnPermissions;
use AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentUserPermissionsResponseBody\data\tablePermissions;

class data extends Model
{
    /**
     * @var string
     */
    public $dataPermissionDefaultPolicy;

    /**
     * @var rowColumnPermissions[]
     */
    public $rowColumnPermissions;

    /**
     * @var tablePermissions[]
     */
    public $tablePermissions;
    protected $_name = [
        'dataPermissionDefaultPolicy' => 'DataPermissionDefaultPolicy',
        'rowColumnPermissions' => 'RowColumnPermissions',
        'tablePermissions' => 'TablePermissions',
    ];

    public function validate()
    {
        if (\is_array($this->rowColumnPermissions)) {
            Model::validateArray($this->rowColumnPermissions);
        }
        if (\is_array($this->tablePermissions)) {
            Model::validateArray($this->tablePermissions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataPermissionDefaultPolicy) {
            $res['DataPermissionDefaultPolicy'] = $this->dataPermissionDefaultPolicy;
        }

        if (null !== $this->rowColumnPermissions) {
            if (\is_array($this->rowColumnPermissions)) {
                $res['RowColumnPermissions'] = [];
                $n1 = 0;
                foreach ($this->rowColumnPermissions as $item1) {
                    $res['RowColumnPermissions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->tablePermissions) {
            if (\is_array($this->tablePermissions)) {
                $res['TablePermissions'] = [];
                $n1 = 0;
                foreach ($this->tablePermissions as $item1) {
                    $res['TablePermissions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['DataPermissionDefaultPolicy'])) {
            $model->dataPermissionDefaultPolicy = $map['DataPermissionDefaultPolicy'];
        }

        if (isset($map['RowColumnPermissions'])) {
            if (!empty($map['RowColumnPermissions'])) {
                $model->rowColumnPermissions = [];
                $n1 = 0;
                foreach ($map['RowColumnPermissions'] as $item1) {
                    $model->rowColumnPermissions[$n1] = rowColumnPermissions::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['TablePermissions'])) {
            if (!empty($map['TablePermissions'])) {
                $model->tablePermissions = [];
                $n1 = 0;
                foreach ($map['TablePermissions'] as $item1) {
                    $model->tablePermissions[$n1] = tablePermissions::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
