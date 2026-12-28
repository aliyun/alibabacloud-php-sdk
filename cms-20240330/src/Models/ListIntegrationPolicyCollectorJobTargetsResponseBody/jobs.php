<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\ListIntegrationPolicyCollectorJobTargetsResponseBody;

use AlibabaCloud\Dara\Model;

class jobs extends Model
{
    /**
     * @var int
     */
    public $activeTargetCount;

    /**
     * @var int
     */
    public $downTargetCount;

    /**
     * @var int
     */
    public $droppedTargetCount;

    /**
     * @var string
     */
    public $jobName;

    /**
     * @var float
     */
    public $lastScrapeDuration;

    /**
     * @var int
     */
    public $lastScrapeSeries;

    /**
     * @var string
     */
    public $lastScrapeTime;

    /**
     * @var int
     */
    public $unknownTargetCount;

    /**
     * @var int
     */
    public $upTargetCount;
    protected $_name = [
        'activeTargetCount' => 'activeTargetCount',
        'downTargetCount' => 'downTargetCount',
        'droppedTargetCount' => 'droppedTargetCount',
        'jobName' => 'jobName',
        'lastScrapeDuration' => 'lastScrapeDuration',
        'lastScrapeSeries' => 'lastScrapeSeries',
        'lastScrapeTime' => 'lastScrapeTime',
        'unknownTargetCount' => 'unknownTargetCount',
        'upTargetCount' => 'upTargetCount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->activeTargetCount) {
            $res['activeTargetCount'] = $this->activeTargetCount;
        }

        if (null !== $this->downTargetCount) {
            $res['downTargetCount'] = $this->downTargetCount;
        }

        if (null !== $this->droppedTargetCount) {
            $res['droppedTargetCount'] = $this->droppedTargetCount;
        }

        if (null !== $this->jobName) {
            $res['jobName'] = $this->jobName;
        }

        if (null !== $this->lastScrapeDuration) {
            $res['lastScrapeDuration'] = $this->lastScrapeDuration;
        }

        if (null !== $this->lastScrapeSeries) {
            $res['lastScrapeSeries'] = $this->lastScrapeSeries;
        }

        if (null !== $this->lastScrapeTime) {
            $res['lastScrapeTime'] = $this->lastScrapeTime;
        }

        if (null !== $this->unknownTargetCount) {
            $res['unknownTargetCount'] = $this->unknownTargetCount;
        }

        if (null !== $this->upTargetCount) {
            $res['upTargetCount'] = $this->upTargetCount;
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
        if (isset($map['activeTargetCount'])) {
            $model->activeTargetCount = $map['activeTargetCount'];
        }

        if (isset($map['downTargetCount'])) {
            $model->downTargetCount = $map['downTargetCount'];
        }

        if (isset($map['droppedTargetCount'])) {
            $model->droppedTargetCount = $map['droppedTargetCount'];
        }

        if (isset($map['jobName'])) {
            $model->jobName = $map['jobName'];
        }

        if (isset($map['lastScrapeDuration'])) {
            $model->lastScrapeDuration = $map['lastScrapeDuration'];
        }

        if (isset($map['lastScrapeSeries'])) {
            $model->lastScrapeSeries = $map['lastScrapeSeries'];
        }

        if (isset($map['lastScrapeTime'])) {
            $model->lastScrapeTime = $map['lastScrapeTime'];
        }

        if (isset($map['unknownTargetCount'])) {
            $model->unknownTargetCount = $map['unknownTargetCount'];
        }

        if (isset($map['upTargetCount'])) {
            $model->upTargetCount = $map['upTargetCount'];
        }

        return $model;
    }
}
