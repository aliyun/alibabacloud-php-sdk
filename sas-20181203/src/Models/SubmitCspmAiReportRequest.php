<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class SubmitCspmAiReportRequest extends Model
{
    /**
     * @var string
     */
    public $checkScope;

    /**
     * @var int
     */
    public $endTime;

    /**
     * @var string
     */
    public $idempotentKey;

    /**
     * @var string
     */
    public $lang;

    /**
     * @var string
     */
    public $mode;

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
    public $taskId;

    /**
     * @var string[]
     */
    public $vendors;
    protected $_name = [
        'checkScope' => 'CheckScope',
        'endTime' => 'EndTime',
        'idempotentKey' => 'IdempotentKey',
        'lang' => 'Lang',
        'mode' => 'Mode',
        'reportName' => 'ReportName',
        'startTime' => 'StartTime',
        'taskId' => 'TaskId',
        'vendors' => 'Vendors',
    ];

    public function validate()
    {
        if (\is_array($this->vendors)) {
            Model::validateArray($this->vendors);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->checkScope) {
            $res['CheckScope'] = $this->checkScope;
        }

        if (null !== $this->endTime) {
            $res['EndTime'] = $this->endTime;
        }

        if (null !== $this->idempotentKey) {
            $res['IdempotentKey'] = $this->idempotentKey;
        }

        if (null !== $this->lang) {
            $res['Lang'] = $this->lang;
        }

        if (null !== $this->mode) {
            $res['Mode'] = $this->mode;
        }

        if (null !== $this->reportName) {
            $res['ReportName'] = $this->reportName;
        }

        if (null !== $this->startTime) {
            $res['StartTime'] = $this->startTime;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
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
            $model->checkScope = $map['CheckScope'];
        }

        if (isset($map['EndTime'])) {
            $model->endTime = $map['EndTime'];
        }

        if (isset($map['IdempotentKey'])) {
            $model->idempotentKey = $map['IdempotentKey'];
        }

        if (isset($map['Lang'])) {
            $model->lang = $map['Lang'];
        }

        if (isset($map['Mode'])) {
            $model->mode = $map['Mode'];
        }

        if (isset($map['ReportName'])) {
            $model->reportName = $map['ReportName'];
        }

        if (isset($map['StartTime'])) {
            $model->startTime = $map['StartTime'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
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
