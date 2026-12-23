<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dms\V20250414\Models\DescribeDataAgentUserPermissionsResponseBody\data;

use AlibabaCloud\Dara\Model;

class tablePermissions extends Model
{
    /**
     * @var string[]
     */
    public $allowedTables;

    /**
     * @var string
     */
    public $databaseKey;

    /**
     * @var string[]
     */
    public $deniedTables;
    protected $_name = [
        'allowedTables' => 'AllowedTables',
        'databaseKey' => 'DatabaseKey',
        'deniedTables' => 'DeniedTables',
    ];

    public function validate()
    {
        if (\is_array($this->allowedTables)) {
            Model::validateArray($this->allowedTables);
        }
        if (\is_array($this->deniedTables)) {
            Model::validateArray($this->deniedTables);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowedTables) {
            if (\is_array($this->allowedTables)) {
                $res['AllowedTables'] = [];
                $n1 = 0;
                foreach ($this->allowedTables as $item1) {
                    $res['AllowedTables'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->databaseKey) {
            $res['DatabaseKey'] = $this->databaseKey;
        }

        if (null !== $this->deniedTables) {
            if (\is_array($this->deniedTables)) {
                $res['DeniedTables'] = [];
                $n1 = 0;
                foreach ($this->deniedTables as $item1) {
                    $res['DeniedTables'][$n1] = $item1;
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
        if (isset($map['AllowedTables'])) {
            if (!empty($map['AllowedTables'])) {
                $model->allowedTables = [];
                $n1 = 0;
                foreach ($map['AllowedTables'] as $item1) {
                    $model->allowedTables[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['DatabaseKey'])) {
            $model->databaseKey = $map['DatabaseKey'];
        }

        if (isset($map['DeniedTables'])) {
            if (!empty($map['DeniedTables'])) {
                $model->deniedTables = [];
                $n1 = 0;
                foreach ($map['DeniedTables'] as $item1) {
                    $model->deniedTables[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
