<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingsStatisticsResponseBody\findingsStatistics;

class GetFindingsStatisticsResponseBody extends Model
{
    /**
     * @var findingsStatistics
     */
    public $findingsStatistics;

    /**
     * @var string
     */
    public $lastUpdatedTime;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'findingsStatistics' => 'FindingsStatistics',
        'lastUpdatedTime' => 'LastUpdatedTime',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->findingsStatistics) {
            $this->findingsStatistics->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->findingsStatistics) {
            $res['FindingsStatistics'] = null !== $this->findingsStatistics ? $this->findingsStatistics->toArray($noStream) : $this->findingsStatistics;
        }

        if (null !== $this->lastUpdatedTime) {
            $res['LastUpdatedTime'] = $this->lastUpdatedTime;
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
        if (isset($map['FindingsStatistics'])) {
            $model->findingsStatistics = findingsStatistics::fromMap($map['FindingsStatistics']);
        }

        if (isset($map['LastUpdatedTime'])) {
            $model->lastUpdatedTime = $map['LastUpdatedTime'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
