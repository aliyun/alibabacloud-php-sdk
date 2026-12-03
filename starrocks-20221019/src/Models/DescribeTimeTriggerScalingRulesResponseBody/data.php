<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Starrocks\V20221019\Models\DescribeTimeTriggerScalingRulesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Starrocks\V20221019\Models\DescribeTimeTriggerScalingRulesResponseBody\data\scalingInRule;
use AlibabaCloud\SDK\Starrocks\V20221019\Models\DescribeTimeTriggerScalingRulesResponseBody\data\scalingOutRule;
use AlibabaCloud\SDK\Starrocks\V20221019\Models\DescribeTimeTriggerScalingRulesResponseBody\data\schedule;

class data extends Model
{
    /**
     * @var string
     */
    public $nodeNumber;

    /**
     * @var scalingInRule
     */
    public $scalingInRule;

    /**
     * @var scalingOutRule
     */
    public $scalingOutRule;

    /**
     * @var string
     */
    public $scalingRuleId;

    /**
     * @var string
     */
    public $scalingRuleName;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $currentWindowEnd;

    /**
     * @var string
     */
    public $currentWindowStart;

    /**
     * @var string
     */
    public $nextWindowEnd;

    /**
     * @var string
     */
    public $nextWindowStart;

    /**
     * @var schedule
     */
    public $schedule;

    /**
     * @var int
     */
    public $schemaVersion;
    protected $_name = [
        'nodeNumber' => 'NodeNumber',
        'scalingInRule' => 'ScalingInRule',
        'scalingOutRule' => 'ScalingOutRule',
        'scalingRuleId' => 'ScalingRuleId',
        'scalingRuleName' => 'ScalingRuleName',
        'status' => 'Status',
        'currentWindowEnd' => 'currentWindowEnd',
        'currentWindowStart' => 'currentWindowStart',
        'nextWindowEnd' => 'nextWindowEnd',
        'nextWindowStart' => 'nextWindowStart',
        'schedule' => 'schedule',
        'schemaVersion' => 'schemaVersion',
    ];

    public function validate()
    {
        if (null !== $this->scalingInRule) {
            $this->scalingInRule->validate();
        }
        if (null !== $this->scalingOutRule) {
            $this->scalingOutRule->validate();
        }
        if (null !== $this->schedule) {
            $this->schedule->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->nodeNumber) {
            $res['NodeNumber'] = $this->nodeNumber;
        }

        if (null !== $this->scalingInRule) {
            $res['ScalingInRule'] = null !== $this->scalingInRule ? $this->scalingInRule->toArray($noStream) : $this->scalingInRule;
        }

        if (null !== $this->scalingOutRule) {
            $res['ScalingOutRule'] = null !== $this->scalingOutRule ? $this->scalingOutRule->toArray($noStream) : $this->scalingOutRule;
        }

        if (null !== $this->scalingRuleId) {
            $res['ScalingRuleId'] = $this->scalingRuleId;
        }

        if (null !== $this->scalingRuleName) {
            $res['ScalingRuleName'] = $this->scalingRuleName;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->currentWindowEnd) {
            $res['currentWindowEnd'] = $this->currentWindowEnd;
        }

        if (null !== $this->currentWindowStart) {
            $res['currentWindowStart'] = $this->currentWindowStart;
        }

        if (null !== $this->nextWindowEnd) {
            $res['nextWindowEnd'] = $this->nextWindowEnd;
        }

        if (null !== $this->nextWindowStart) {
            $res['nextWindowStart'] = $this->nextWindowStart;
        }

        if (null !== $this->schedule) {
            $res['schedule'] = null !== $this->schedule ? $this->schedule->toArray($noStream) : $this->schedule;
        }

        if (null !== $this->schemaVersion) {
            $res['schemaVersion'] = $this->schemaVersion;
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
        if (isset($map['NodeNumber'])) {
            $model->nodeNumber = $map['NodeNumber'];
        }

        if (isset($map['ScalingInRule'])) {
            $model->scalingInRule = scalingInRule::fromMap($map['ScalingInRule']);
        }

        if (isset($map['ScalingOutRule'])) {
            $model->scalingOutRule = scalingOutRule::fromMap($map['ScalingOutRule']);
        }

        if (isset($map['ScalingRuleId'])) {
            $model->scalingRuleId = $map['ScalingRuleId'];
        }

        if (isset($map['ScalingRuleName'])) {
            $model->scalingRuleName = $map['ScalingRuleName'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['currentWindowEnd'])) {
            $model->currentWindowEnd = $map['currentWindowEnd'];
        }

        if (isset($map['currentWindowStart'])) {
            $model->currentWindowStart = $map['currentWindowStart'];
        }

        if (isset($map['nextWindowEnd'])) {
            $model->nextWindowEnd = $map['nextWindowEnd'];
        }

        if (isset($map['nextWindowStart'])) {
            $model->nextWindowStart = $map['nextWindowStart'];
        }

        if (isset($map['schedule'])) {
            $model->schedule = schedule::fromMap($map['schedule']);
        }

        if (isset($map['schemaVersion'])) {
            $model->schemaVersion = $map['schemaVersion'];
        }

        return $model;
    }
}
