<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Rds\V20140815\Models\DescribeAuditLogSchemaResponseBody\columns;

class DescribeAuditLogSchemaResponseBody extends Model
{
    /**
     * @var string
     */
    public $capabilityVersion;

    /**
     * @var columns[]
     */
    public $columns;

    /**
     * @var string
     */
    public $logicalTable;

    /**
     * @var int
     */
    public $maxAggregateMeasures;

    /**
     * @var int
     */
    public $maxAggregateRows;

    /**
     * @var int
     */
    public $maxFilterDepth;

    /**
     * @var int
     */
    public $maxFilterNodes;

    /**
     * @var int
     */
    public $maxInValues;

    /**
     * @var int
     */
    public $maxPageSize;

    /**
     * @var int
     */
    public $maxQueryRangeDays;

    /**
     * @var int
     */
    public $maxQueryRangeSeconds;

    /**
     * @var string
     */
    public $nodeQuerySemantics;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $schemaVersion;

    /**
     * @var string[]
     */
    public $supportedAggregateFunctions;

    /**
     * @var string[]
     */
    public $supportedFilteredAggregateFunctions;

    /**
     * @var string[]
     */
    public $supportedTimeBuckets;

    /**
     * @var bool
     */
    public $supportsDryRun;

    /**
     * @var bool
     */
    public $supportsNodeId;
    protected $_name = [
        'capabilityVersion' => 'CapabilityVersion',
        'columns' => 'Columns',
        'logicalTable' => 'LogicalTable',
        'maxAggregateMeasures' => 'MaxAggregateMeasures',
        'maxAggregateRows' => 'MaxAggregateRows',
        'maxFilterDepth' => 'MaxFilterDepth',
        'maxFilterNodes' => 'MaxFilterNodes',
        'maxInValues' => 'MaxInValues',
        'maxPageSize' => 'MaxPageSize',
        'maxQueryRangeDays' => 'MaxQueryRangeDays',
        'maxQueryRangeSeconds' => 'MaxQueryRangeSeconds',
        'nodeQuerySemantics' => 'NodeQuerySemantics',
        'requestId' => 'RequestId',
        'schemaVersion' => 'SchemaVersion',
        'supportedAggregateFunctions' => 'SupportedAggregateFunctions',
        'supportedFilteredAggregateFunctions' => 'SupportedFilteredAggregateFunctions',
        'supportedTimeBuckets' => 'SupportedTimeBuckets',
        'supportsDryRun' => 'SupportsDryRun',
        'supportsNodeId' => 'SupportsNodeId',
    ];

    public function validate()
    {
        if (\is_array($this->columns)) {
            Model::validateArray($this->columns);
        }
        if (\is_array($this->supportedAggregateFunctions)) {
            Model::validateArray($this->supportedAggregateFunctions);
        }
        if (\is_array($this->supportedFilteredAggregateFunctions)) {
            Model::validateArray($this->supportedFilteredAggregateFunctions);
        }
        if (\is_array($this->supportedTimeBuckets)) {
            Model::validateArray($this->supportedTimeBuckets);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->capabilityVersion) {
            $res['CapabilityVersion'] = $this->capabilityVersion;
        }

        if (null !== $this->columns) {
            if (\is_array($this->columns)) {
                $res['Columns'] = [];
                $n1 = 0;
                foreach ($this->columns as $item1) {
                    $res['Columns'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->logicalTable) {
            $res['LogicalTable'] = $this->logicalTable;
        }

        if (null !== $this->maxAggregateMeasures) {
            $res['MaxAggregateMeasures'] = $this->maxAggregateMeasures;
        }

        if (null !== $this->maxAggregateRows) {
            $res['MaxAggregateRows'] = $this->maxAggregateRows;
        }

        if (null !== $this->maxFilterDepth) {
            $res['MaxFilterDepth'] = $this->maxFilterDepth;
        }

        if (null !== $this->maxFilterNodes) {
            $res['MaxFilterNodes'] = $this->maxFilterNodes;
        }

        if (null !== $this->maxInValues) {
            $res['MaxInValues'] = $this->maxInValues;
        }

        if (null !== $this->maxPageSize) {
            $res['MaxPageSize'] = $this->maxPageSize;
        }

        if (null !== $this->maxQueryRangeDays) {
            $res['MaxQueryRangeDays'] = $this->maxQueryRangeDays;
        }

        if (null !== $this->maxQueryRangeSeconds) {
            $res['MaxQueryRangeSeconds'] = $this->maxQueryRangeSeconds;
        }

        if (null !== $this->nodeQuerySemantics) {
            $res['NodeQuerySemantics'] = $this->nodeQuerySemantics;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->schemaVersion) {
            $res['SchemaVersion'] = $this->schemaVersion;
        }

        if (null !== $this->supportedAggregateFunctions) {
            if (\is_array($this->supportedAggregateFunctions)) {
                $res['SupportedAggregateFunctions'] = [];
                $n1 = 0;
                foreach ($this->supportedAggregateFunctions as $item1) {
                    $res['SupportedAggregateFunctions'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->supportedFilteredAggregateFunctions) {
            if (\is_array($this->supportedFilteredAggregateFunctions)) {
                $res['SupportedFilteredAggregateFunctions'] = [];
                $n1 = 0;
                foreach ($this->supportedFilteredAggregateFunctions as $item1) {
                    $res['SupportedFilteredAggregateFunctions'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->supportedTimeBuckets) {
            if (\is_array($this->supportedTimeBuckets)) {
                $res['SupportedTimeBuckets'] = [];
                $n1 = 0;
                foreach ($this->supportedTimeBuckets as $item1) {
                    $res['SupportedTimeBuckets'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->supportsDryRun) {
            $res['SupportsDryRun'] = $this->supportsDryRun;
        }

        if (null !== $this->supportsNodeId) {
            $res['SupportsNodeId'] = $this->supportsNodeId;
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
        if (isset($map['CapabilityVersion'])) {
            $model->capabilityVersion = $map['CapabilityVersion'];
        }

        if (isset($map['Columns'])) {
            if (!empty($map['Columns'])) {
                $model->columns = [];
                $n1 = 0;
                foreach ($map['Columns'] as $item1) {
                    $model->columns[$n1] = columns::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['LogicalTable'])) {
            $model->logicalTable = $map['LogicalTable'];
        }

        if (isset($map['MaxAggregateMeasures'])) {
            $model->maxAggregateMeasures = $map['MaxAggregateMeasures'];
        }

        if (isset($map['MaxAggregateRows'])) {
            $model->maxAggregateRows = $map['MaxAggregateRows'];
        }

        if (isset($map['MaxFilterDepth'])) {
            $model->maxFilterDepth = $map['MaxFilterDepth'];
        }

        if (isset($map['MaxFilterNodes'])) {
            $model->maxFilterNodes = $map['MaxFilterNodes'];
        }

        if (isset($map['MaxInValues'])) {
            $model->maxInValues = $map['MaxInValues'];
        }

        if (isset($map['MaxPageSize'])) {
            $model->maxPageSize = $map['MaxPageSize'];
        }

        if (isset($map['MaxQueryRangeDays'])) {
            $model->maxQueryRangeDays = $map['MaxQueryRangeDays'];
        }

        if (isset($map['MaxQueryRangeSeconds'])) {
            $model->maxQueryRangeSeconds = $map['MaxQueryRangeSeconds'];
        }

        if (isset($map['NodeQuerySemantics'])) {
            $model->nodeQuerySemantics = $map['NodeQuerySemantics'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['SchemaVersion'])) {
            $model->schemaVersion = $map['SchemaVersion'];
        }

        if (isset($map['SupportedAggregateFunctions'])) {
            if (!empty($map['SupportedAggregateFunctions'])) {
                $model->supportedAggregateFunctions = [];
                $n1 = 0;
                foreach ($map['SupportedAggregateFunctions'] as $item1) {
                    $model->supportedAggregateFunctions[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SupportedFilteredAggregateFunctions'])) {
            if (!empty($map['SupportedFilteredAggregateFunctions'])) {
                $model->supportedFilteredAggregateFunctions = [];
                $n1 = 0;
                foreach ($map['SupportedFilteredAggregateFunctions'] as $item1) {
                    $model->supportedFilteredAggregateFunctions[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SupportedTimeBuckets'])) {
            if (!empty($map['SupportedTimeBuckets'])) {
                $model->supportedTimeBuckets = [];
                $n1 = 0;
                foreach ($map['SupportedTimeBuckets'] as $item1) {
                    $model->supportedTimeBuckets[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SupportsDryRun'])) {
            $model->supportsDryRun = $map['SupportsDryRun'];
        }

        if (isset($map['SupportsNodeId'])) {
            $model->supportsNodeId = $map['SupportsNodeId'];
        }

        return $model;
    }
}
