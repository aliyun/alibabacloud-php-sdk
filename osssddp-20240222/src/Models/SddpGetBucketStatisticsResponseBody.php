<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OssSddp\V20240222\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetBucketStatisticsResponseBody\ruleList;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpGetBucketStatisticsResponseBody\stat;

class SddpGetBucketStatisticsResponseBody extends Model
{
    /**
     * @var string
     */
    public $requestId;

    /**
     * @var ruleList[]
     */
    public $ruleList;

    /**
     * @var stat
     */
    public $stat;

    /**
     * @var string
     */
    public $syncStatus;

    /**
     * @var string
     */
    public $usageStatistics;
    protected $_name = [
        'requestId' => 'RequestId',
        'ruleList' => 'RuleList',
        'stat' => 'Stat',
        'syncStatus' => 'SyncStatus',
        'usageStatistics' => 'UsageStatistics',
    ];

    public function validate()
    {
        if (\is_array($this->ruleList)) {
            Model::validateArray($this->ruleList);
        }
        if (null !== $this->stat) {
            $this->stat->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->ruleList) {
            if (\is_array($this->ruleList)) {
                $res['RuleList'] = [];
                $n1 = 0;
                foreach ($this->ruleList as $item1) {
                    $res['RuleList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->stat) {
            $res['Stat'] = null !== $this->stat ? $this->stat->toArray($noStream) : $this->stat;
        }

        if (null !== $this->syncStatus) {
            $res['SyncStatus'] = $this->syncStatus;
        }

        if (null !== $this->usageStatistics) {
            $res['UsageStatistics'] = $this->usageStatistics;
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
        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['RuleList'])) {
            if (!empty($map['RuleList'])) {
                $model->ruleList = [];
                $n1 = 0;
                foreach ($map['RuleList'] as $item1) {
                    $model->ruleList[$n1] = ruleList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Stat'])) {
            $model->stat = stat::fromMap($map['Stat']);
        }

        if (isset($map['SyncStatus'])) {
            $model->syncStatus = $map['SyncStatus'];
        }

        if (isset($map['UsageStatistics'])) {
            $model->usageStatistics = $map['UsageStatistics'];
        }

        return $model;
    }
}
