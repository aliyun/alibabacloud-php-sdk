<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class MarketingDiagnosisSummary extends Model
{
    /**
     * @var float
     */
    public $brandMentionRate;

    /**
     * @var string
     */
    public $brandName;

    /**
     * @var int
     */
    public $completedAt;

    /**
     * @var string
     */
    public $diagnosisId;

    /**
     * @var string
     */
    public $targetUrl;

    /**
     * @var string
     */
    public $taskId;
    protected $_name = [
        'brandMentionRate' => 'BrandMentionRate',
        'brandName' => 'BrandName',
        'completedAt' => 'CompletedAt',
        'diagnosisId' => 'DiagnosisId',
        'targetUrl' => 'TargetUrl',
        'taskId' => 'TaskId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->brandMentionRate) {
            $res['BrandMentionRate'] = $this->brandMentionRate;
        }

        if (null !== $this->brandName) {
            $res['BrandName'] = $this->brandName;
        }

        if (null !== $this->completedAt) {
            $res['CompletedAt'] = $this->completedAt;
        }

        if (null !== $this->diagnosisId) {
            $res['DiagnosisId'] = $this->diagnosisId;
        }

        if (null !== $this->targetUrl) {
            $res['TargetUrl'] = $this->targetUrl;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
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
        if (isset($map['BrandMentionRate'])) {
            $model->brandMentionRate = $map['BrandMentionRate'];
        }

        if (isset($map['BrandName'])) {
            $model->brandName = $map['BrandName'];
        }

        if (isset($map['CompletedAt'])) {
            $model->completedAt = $map['CompletedAt'];
        }

        if (isset($map['DiagnosisId'])) {
            $model->diagnosisId = $map['DiagnosisId'];
        }

        if (isset($map['TargetUrl'])) {
            $model->targetUrl = $map['TargetUrl'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        return $model;
    }
}
