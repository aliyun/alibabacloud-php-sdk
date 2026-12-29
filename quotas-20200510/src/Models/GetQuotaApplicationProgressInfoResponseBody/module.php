<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Quotas\V20200510\Models\GetQuotaApplicationProgressInfoResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Quotas\V20200510\Models\GetQuotaApplicationProgressInfoResponseBody\module\estimatedApprovalDuration;
use AlibabaCloud\SDK\Quotas\V20200510\Models\GetQuotaApplicationProgressInfoResponseBody\module\reminderInfo;

class module extends Model
{
    /**
     * @var string
     */
    public $applicationId;

    /**
     * @var estimatedApprovalDuration
     */
    public $estimatedApprovalDuration;

    /**
     * @var int
     */
    public $percent;

    /**
     * @var reminderInfo
     */
    public $reminderInfo;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'applicationId' => 'ApplicationId',
        'estimatedApprovalDuration' => 'EstimatedApprovalDuration',
        'percent' => 'Percent',
        'reminderInfo' => 'ReminderInfo',
        'status' => 'Status',
    ];

    public function validate()
    {
        if (null !== $this->estimatedApprovalDuration) {
            $this->estimatedApprovalDuration->validate();
        }
        if (null !== $this->reminderInfo) {
            $this->reminderInfo->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->applicationId) {
            $res['ApplicationId'] = $this->applicationId;
        }

        if (null !== $this->estimatedApprovalDuration) {
            $res['EstimatedApprovalDuration'] = null !== $this->estimatedApprovalDuration ? $this->estimatedApprovalDuration->toArray($noStream) : $this->estimatedApprovalDuration;
        }

        if (null !== $this->percent) {
            $res['Percent'] = $this->percent;
        }

        if (null !== $this->reminderInfo) {
            $res['ReminderInfo'] = null !== $this->reminderInfo ? $this->reminderInfo->toArray($noStream) : $this->reminderInfo;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['ApplicationId'])) {
            $model->applicationId = $map['ApplicationId'];
        }

        if (isset($map['EstimatedApprovalDuration'])) {
            $model->estimatedApprovalDuration = estimatedApprovalDuration::fromMap($map['EstimatedApprovalDuration']);
        }

        if (isset($map['Percent'])) {
            $model->percent = $map['Percent'];
        }

        if (isset($map['ReminderInfo'])) {
            $model->reminderInfo = reminderInfo::fromMap($map['ReminderInfo']);
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
