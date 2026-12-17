<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\ListCspmAiReportHistoryResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\ListCspmAiReportHistoryResponseBody\list_\checkScope;

class list_ extends Model
{
    /**
     * @var checkScope[]
     */
    public $checkScope;

    /**
     * @var string
     */
    public $downloadUrl;

    /**
     * @var int
     */
    public $endTime;

    /**
     * @var string
     */
    public $failReason;

    /**
     * @var string
     */
    public $mode;

    /**
     * @var string
     */
    public $reportId;

    /**
     * @var string
     */
    public $reportName;

    /**
     * @var int
     */
    public $startTime;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int
     */
    public $taskType;

    /**
     * @var string[]
     */
    public $vendors;
    protected $_name = [
        'checkScope' => 'CheckScope',
        'downloadUrl' => 'DownloadUrl',
        'endTime' => 'EndTime',
        'failReason' => 'FailReason',
        'mode' => 'Mode',
        'reportId' => 'ReportId',
        'reportName' => 'ReportName',
        'startTime' => 'StartTime',
        'status' => 'Status',
        'taskType' => 'TaskType',
        'vendors' => 'Vendors',
    ];

    public function validate()
    {
        if (\is_array($this->checkScope)) {
            Model::validateArray($this->checkScope);
        }
        if (\is_array($this->vendors)) {
            Model::validateArray($this->vendors);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->checkScope) {
            if (\is_array($this->checkScope)) {
                $res['CheckScope'] = [];
                $n1 = 0;
                foreach ($this->checkScope as $item1) {
                    $res['CheckScope'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->downloadUrl) {
            $res['DownloadUrl'] = $this->downloadUrl;
        }

        if (null !== $this->endTime) {
            $res['EndTime'] = $this->endTime;
        }

        if (null !== $this->failReason) {
            $res['FailReason'] = $this->failReason;
        }

        if (null !== $this->mode) {
            $res['Mode'] = $this->mode;
        }

        if (null !== $this->reportId) {
            $res['ReportId'] = $this->reportId;
        }

        if (null !== $this->reportName) {
            $res['ReportName'] = $this->reportName;
        }

        if (null !== $this->startTime) {
            $res['StartTime'] = $this->startTime;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->taskType) {
            $res['TaskType'] = $this->taskType;
        }

        if (null !== $this->vendors) {
            if (\is_array($this->vendors)) {
                $res['Vendors'] = [];
                $n1 = 0;
                foreach ($this->vendors as $item1) {
                    $res['Vendors'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['CheckScope'])) {
            if (!empty($map['CheckScope'])) {
                $model->checkScope = [];
                $n1 = 0;
                foreach ($map['CheckScope'] as $item1) {
                    $model->checkScope[$n1] = checkScope::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['DownloadUrl'])) {
            $model->downloadUrl = $map['DownloadUrl'];
        }

        if (isset($map['EndTime'])) {
            $model->endTime = $map['EndTime'];
        }

        if (isset($map['FailReason'])) {
            $model->failReason = $map['FailReason'];
        }

        if (isset($map['Mode'])) {
            $model->mode = $map['Mode'];
        }

        if (isset($map['ReportId'])) {
            $model->reportId = $map['ReportId'];
        }

        if (isset($map['ReportName'])) {
            $model->reportName = $map['ReportName'];
        }

        if (isset($map['StartTime'])) {
            $model->startTime = $map['StartTime'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TaskType'])) {
            $model->taskType = $map['TaskType'];
        }

        if (isset($map['Vendors'])) {
            if (!empty($map['Vendors'])) {
                $model->vendors = [];
                $n1 = 0;
                foreach ($map['Vendors'] as $item1) {
                    $model->vendors[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
