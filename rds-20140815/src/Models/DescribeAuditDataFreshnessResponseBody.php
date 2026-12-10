<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Rds\V20140815\Models\DescribeAuditDataFreshnessResponseBody\dataCompleteness;

class DescribeAuditDataFreshnessResponseBody extends Model
{
    /**
     * @var dataCompleteness
     */
    public $dataCompleteness;

    /**
     * @var string
     */
    public $lastCheckedTime;

    /**
     * @var string
     */
    public $lastSuccessfulIngestionTime;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'dataCompleteness' => 'DataCompleteness',
        'lastCheckedTime' => 'LastCheckedTime',
        'lastSuccessfulIngestionTime' => 'LastSuccessfulIngestionTime',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->dataCompleteness) {
            $this->dataCompleteness->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataCompleteness) {
            $res['DataCompleteness'] = null !== $this->dataCompleteness ? $this->dataCompleteness->toArray($noStream) : $this->dataCompleteness;
        }

        if (null !== $this->lastCheckedTime) {
            $res['LastCheckedTime'] = $this->lastCheckedTime;
        }

        if (null !== $this->lastSuccessfulIngestionTime) {
            $res['LastSuccessfulIngestionTime'] = $this->lastSuccessfulIngestionTime;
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
        if (isset($map['DataCompleteness'])) {
            $model->dataCompleteness = dataCompleteness::fromMap($map['DataCompleteness']);
        }

        if (isset($map['LastCheckedTime'])) {
            $model->lastCheckedTime = $map['LastCheckedTime'];
        }

        if (isset($map['LastSuccessfulIngestionTime'])) {
            $model->lastSuccessfulIngestionTime = $map['LastSuccessfulIngestionTime'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
