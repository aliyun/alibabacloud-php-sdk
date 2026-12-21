<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\BatchGetDataSourceTablesResponseBody\dataSourceTables;

class BatchGetDataSourceTablesResponseBody extends Model
{
    /**
     * @var dataSourceTables[]
     */
    public $dataSourceTables;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'dataSourceTables' => 'DataSourceTables',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->dataSourceTables)) {
            Model::validateArray($this->dataSourceTables);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataSourceTables) {
            if (\is_array($this->dataSourceTables)) {
                $res['DataSourceTables'] = [];
                $n1 = 0;
                foreach ($this->dataSourceTables as $item1) {
                    $res['DataSourceTables'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['DataSourceTables'])) {
            if (!empty($map['DataSourceTables'])) {
                $model->dataSourceTables = [];
                $n1 = 0;
                foreach ($map['DataSourceTables'] as $item1) {
                    $model->dataSourceTables[$n1] = dataSourceTables::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
