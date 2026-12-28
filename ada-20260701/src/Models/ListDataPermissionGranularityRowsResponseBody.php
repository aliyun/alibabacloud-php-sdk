<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListDataPermissionGranularityRowsResponseBody\rows;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListDataPermissionGranularityRowsResponseBody\slots;

class ListDataPermissionGranularityRowsResponseBody extends Model
{
    /**
     * @var string
     */
    public $granularityId;

    /**
     * @var string
     */
    public $managedTableName;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var rows[]
     */
    public $rows;

    /**
     * @var slots[]
     */
    public $slots;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'granularityId' => 'GranularityId',
        'managedTableName' => 'ManagedTableName',
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
        'requestId' => 'RequestId',
        'rows' => 'Rows',
        'slots' => 'Slots',
        'totalCount' => 'TotalCount',
    ];

    public function validate()
    {
        if (\is_array($this->rows)) {
            Model::validateArray($this->rows);
        }
        if (\is_array($this->slots)) {
            Model::validateArray($this->slots);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->granularityId) {
            $res['GranularityId'] = $this->granularityId;
        }

        if (null !== $this->managedTableName) {
            $res['ManagedTableName'] = $this->managedTableName;
        }

        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->rows) {
            if (\is_array($this->rows)) {
                $res['Rows'] = [];
                $n1 = 0;
                foreach ($this->rows as $item1) {
                    $res['Rows'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->slots) {
            if (\is_array($this->slots)) {
                $res['Slots'] = [];
                $n1 = 0;
                foreach ($this->slots as $item1) {
                    $res['Slots'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->totalCount) {
            $res['TotalCount'] = $this->totalCount;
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
        if (isset($map['GranularityId'])) {
            $model->granularityId = $map['GranularityId'];
        }

        if (isset($map['ManagedTableName'])) {
            $model->managedTableName = $map['ManagedTableName'];
        }

        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Rows'])) {
            if (!empty($map['Rows'])) {
                $model->rows = [];
                $n1 = 0;
                foreach ($map['Rows'] as $item1) {
                    $model->rows[$n1] = rows::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Slots'])) {
            if (!empty($map['Slots'])) {
                $model->slots = [];
                $n1 = 0;
                foreach ($map['Slots'] as $item1) {
                    $model->slots[$n1] = slots::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['TotalCount'])) {
            $model->totalCount = $map['TotalCount'];
        }

        return $model;
    }
}
