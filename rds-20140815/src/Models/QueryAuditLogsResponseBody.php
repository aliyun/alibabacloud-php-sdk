<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Rds\V20140815\Models\QueryAuditLogsResponseBody\columns;
use AlibabaCloud\SDK\Rds\V20140815\Models\QueryAuditLogsResponseBody\dataCompleteness;
use AlibabaCloud\SDK\Rds\V20140815\Models\QueryAuditLogsResponseBody\statistics;

class QueryAuditLogsResponseBody extends Model
{
    /**
     * @var columns[]
     */
    public $columns;

    /**
     * @var dataCompleteness
     */
    public $dataCompleteness;

    /**
     * @var bool
     */
    public $dryRun;

    /**
     * @var int
     */
    public $estimatedScannedBytes;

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
    public $queryId;

    /**
     * @var mixed[][]
     */
    public $records;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $schemaVersion;

    /**
     * @var string
     */
    public $snapshotId;

    /**
     * @var statistics
     */
    public $statistics;

    /**
     * @var bool
     */
    public $truncated;

    /**
     * @var string[]
     */
    public $warnings;
    protected $_name = [
        'columns' => 'Columns',
        'dataCompleteness' => 'DataCompleteness',
        'dryRun' => 'DryRun',
        'estimatedScannedBytes' => 'EstimatedScannedBytes',
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
        'queryId' => 'QueryId',
        'records' => 'Records',
        'requestId' => 'RequestId',
        'schemaVersion' => 'SchemaVersion',
        'snapshotId' => 'SnapshotId',
        'statistics' => 'Statistics',
        'truncated' => 'Truncated',
        'warnings' => 'Warnings',
    ];

    public function validate()
    {
        if (\is_array($this->columns)) {
            Model::validateArray($this->columns);
        }
        if (null !== $this->dataCompleteness) {
            $this->dataCompleteness->validate();
        }
        if (\is_array($this->records)) {
            Model::validateArray($this->records);
        }
        if (null !== $this->statistics) {
            $this->statistics->validate();
        }
        if (\is_array($this->warnings)) {
            Model::validateArray($this->warnings);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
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

        if (null !== $this->dataCompleteness) {
            $res['DataCompleteness'] = null !== $this->dataCompleteness ? $this->dataCompleteness->toArray($noStream) : $this->dataCompleteness;
        }

        if (null !== $this->dryRun) {
            $res['DryRun'] = $this->dryRun;
        }

        if (null !== $this->estimatedScannedBytes) {
            $res['EstimatedScannedBytes'] = $this->estimatedScannedBytes;
        }

        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->queryId) {
            $res['QueryId'] = $this->queryId;
        }

        if (null !== $this->records) {
            if (\is_array($this->records)) {
                $res['Records'] = [];
                $n1 = 0;
                foreach ($this->records as $item1) {
                    if (\is_array($item1)) {
                        $res['Records'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['Records'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->schemaVersion) {
            $res['SchemaVersion'] = $this->schemaVersion;
        }

        if (null !== $this->snapshotId) {
            $res['SnapshotId'] = $this->snapshotId;
        }

        if (null !== $this->statistics) {
            $res['Statistics'] = null !== $this->statistics ? $this->statistics->toArray($noStream) : $this->statistics;
        }

        if (null !== $this->truncated) {
            $res['Truncated'] = $this->truncated;
        }

        if (null !== $this->warnings) {
            if (\is_array($this->warnings)) {
                $res['Warnings'] = [];
                $n1 = 0;
                foreach ($this->warnings as $item1) {
                    $res['Warnings'][$n1] = $item1;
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

        if (isset($map['DataCompleteness'])) {
            $model->dataCompleteness = dataCompleteness::fromMap($map['DataCompleteness']);
        }

        if (isset($map['DryRun'])) {
            $model->dryRun = $map['DryRun'];
        }

        if (isset($map['EstimatedScannedBytes'])) {
            $model->estimatedScannedBytes = $map['EstimatedScannedBytes'];
        }

        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['QueryId'])) {
            $model->queryId = $map['QueryId'];
        }

        if (isset($map['Records'])) {
            if (!empty($map['Records'])) {
                $model->records = [];
                $n1 = 0;
                foreach ($map['Records'] as $item1) {
                    if (!empty($item1)) {
                        $model->records[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->records[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['SchemaVersion'])) {
            $model->schemaVersion = $map['SchemaVersion'];
        }

        if (isset($map['SnapshotId'])) {
            $model->snapshotId = $map['SnapshotId'];
        }

        if (isset($map['Statistics'])) {
            $model->statistics = statistics::fromMap($map['Statistics']);
        }

        if (isset($map['Truncated'])) {
            $model->truncated = $map['Truncated'];
        }

        if (isset($map['Warnings'])) {
            if (!empty($map['Warnings'])) {
                $model->warnings = [];
                $n1 = 0;
                foreach ($map['Warnings'] as $item1) {
                    $model->warnings[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
