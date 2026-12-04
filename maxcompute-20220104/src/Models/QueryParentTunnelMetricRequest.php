<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class QueryParentTunnelMetricRequest extends Model
{
    /**
     * @var string[]
     */
    public $groupList;

    /**
     * @var int
     */
    public $interval;

    /**
     * @var string
     */
    public $parentQuotaNickname;

    /**
     * @var int
     */
    public $endTime;

    /**
     * @var int
     */
    public $startTime;

    /**
     * @var string
     */
    public $strategy;
    protected $_name = [
        'groupList' => 'groupList',
        'interval' => 'interval',
        'parentQuotaNickname' => 'parentQuotaNickname',
        'endTime' => 'endTime',
        'startTime' => 'startTime',
        'strategy' => 'strategy',
    ];

    public function validate()
    {
        if (\is_array($this->groupList)) {
            Model::validateArray($this->groupList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->groupList) {
            if (\is_array($this->groupList)) {
                $res['groupList'] = [];
                $n1 = 0;
                foreach ($this->groupList as $item1) {
                    $res['groupList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->interval) {
            $res['interval'] = $this->interval;
        }

        if (null !== $this->parentQuotaNickname) {
            $res['parentQuotaNickname'] = $this->parentQuotaNickname;
        }

        if (null !== $this->endTime) {
            $res['endTime'] = $this->endTime;
        }

        if (null !== $this->startTime) {
            $res['startTime'] = $this->startTime;
        }

        if (null !== $this->strategy) {
            $res['strategy'] = $this->strategy;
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
        if (isset($map['groupList'])) {
            if (!empty($map['groupList'])) {
                $model->groupList = [];
                $n1 = 0;
                foreach ($map['groupList'] as $item1) {
                    $model->groupList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['interval'])) {
            $model->interval = $map['interval'];
        }

        if (isset($map['parentQuotaNickname'])) {
            $model->parentQuotaNickname = $map['parentQuotaNickname'];
        }

        if (isset($map['endTime'])) {
            $model->endTime = $map['endTime'];
        }

        if (isset($map['startTime'])) {
            $model->startTime = $map['startTime'];
        }

        if (isset($map['strategy'])) {
            $model->strategy = $map['strategy'];
        }

        return $model;
    }
}
