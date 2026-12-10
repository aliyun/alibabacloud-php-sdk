<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models\DescribeSQLCatalogTemplatesResponseBody\trendTemplates;

use AlibabaCloud\Dara\Model;

class windowMetrics extends Model
{
    /**
     * @var float
     */
    public $averageLatencyMicroseconds;

    /**
     * @var int
     */
    public $errorCount;

    /**
     * @var int
     */
    public $executionCount;

    /**
     * @var int
     */
    public $maximumLatencyMicroseconds;

    /**
     * @var int
     */
    public $rowsExamined;
    protected $_name = [
        'averageLatencyMicroseconds' => 'AverageLatencyMicroseconds',
        'errorCount' => 'ErrorCount',
        'executionCount' => 'ExecutionCount',
        'maximumLatencyMicroseconds' => 'MaximumLatencyMicroseconds',
        'rowsExamined' => 'RowsExamined',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->averageLatencyMicroseconds) {
            $res['AverageLatencyMicroseconds'] = $this->averageLatencyMicroseconds;
        }

        if (null !== $this->errorCount) {
            $res['ErrorCount'] = $this->errorCount;
        }

        if (null !== $this->executionCount) {
            $res['ExecutionCount'] = $this->executionCount;
        }

        if (null !== $this->maximumLatencyMicroseconds) {
            $res['MaximumLatencyMicroseconds'] = $this->maximumLatencyMicroseconds;
        }

        if (null !== $this->rowsExamined) {
            $res['RowsExamined'] = $this->rowsExamined;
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
        if (isset($map['AverageLatencyMicroseconds'])) {
            $model->averageLatencyMicroseconds = $map['AverageLatencyMicroseconds'];
        }

        if (isset($map['ErrorCount'])) {
            $model->errorCount = $map['ErrorCount'];
        }

        if (isset($map['ExecutionCount'])) {
            $model->executionCount = $map['ExecutionCount'];
        }

        if (isset($map['MaximumLatencyMicroseconds'])) {
            $model->maximumLatencyMicroseconds = $map['MaximumLatencyMicroseconds'];
        }

        if (isset($map['RowsExamined'])) {
            $model->rowsExamined = $map['RowsExamined'];
        }

        return $model;
    }
}
