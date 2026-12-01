<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AISC\V20260101\Models\ListSubTasksResponseBody\data\taskResultMessage;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AISC\V20260101\Models\ListSubTasksResponseBody\data\taskResultMessage\skillCheckResult\riskInfo;

class skillCheckResult extends Model
{
    /**
     * @var string
     */
    public $enReportUrl;

    /**
     * @var string
     */
    public $enRiskName;

    /**
     * @var riskInfo[]
     */
    public $riskInfo;

    /**
     * @var int
     */
    public $score;

    /**
     * @var string
     */
    public $zhReportUrl;
    protected $_name = [
        'enReportUrl' => 'EnReportUrl',
        'enRiskName' => 'EnRiskName',
        'riskInfo' => 'RiskInfo',
        'score' => 'Score',
        'zhReportUrl' => 'ZhReportUrl',
    ];

    public function validate()
    {
        if (\is_array($this->riskInfo)) {
            Model::validateArray($this->riskInfo);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->enReportUrl) {
            $res['EnReportUrl'] = $this->enReportUrl;
        }

        if (null !== $this->enRiskName) {
            $res['EnRiskName'] = $this->enRiskName;
        }

        if (null !== $this->riskInfo) {
            if (\is_array($this->riskInfo)) {
                $res['RiskInfo'] = [];
                $n1 = 0;
                foreach ($this->riskInfo as $item1) {
                    $res['RiskInfo'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->score) {
            $res['Score'] = $this->score;
        }

        if (null !== $this->zhReportUrl) {
            $res['ZhReportUrl'] = $this->zhReportUrl;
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
        if (isset($map['EnReportUrl'])) {
            $model->enReportUrl = $map['EnReportUrl'];
        }

        if (isset($map['EnRiskName'])) {
            $model->enRiskName = $map['EnRiskName'];
        }

        if (isset($map['RiskInfo'])) {
            if (!empty($map['RiskInfo'])) {
                $model->riskInfo = [];
                $n1 = 0;
                foreach ($map['RiskInfo'] as $item1) {
                    $model->riskInfo[$n1] = riskInfo::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Score'])) {
            $model->score = $map['Score'];
        }

        if (isset($map['ZhReportUrl'])) {
            $model->zhReportUrl = $map['ZhReportUrl'];
        }

        return $model;
    }
}
