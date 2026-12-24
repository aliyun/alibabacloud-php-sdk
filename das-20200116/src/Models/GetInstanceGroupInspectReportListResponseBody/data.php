<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DAS\V20200116\Models\GetInstanceGroupInspectReportListResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $endDate;

    /**
     * @var string
     */
    public $region;

    /**
     * @var string
     */
    public $reportDate;

    /**
     * @var string
     */
    public $reportId;

    /**
     * @var string
     */
    public $reportLanguage;

    /**
     * @var string
     */
    public $reportType;

    /**
     * @var string[]
     */
    public $sections;

    /**
     * @var string
     */
    public $startDate;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'createTime' => 'CreateTime',
        'endDate' => 'EndDate',
        'region' => 'Region',
        'reportDate' => 'ReportDate',
        'reportId' => 'ReportId',
        'reportLanguage' => 'ReportLanguage',
        'reportType' => 'ReportType',
        'sections' => 'Sections',
        'startDate' => 'StartDate',
        'status' => 'Status',
    ];

    public function validate()
    {
        if (\is_array($this->sections)) {
            Model::validateArray($this->sections);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->endDate) {
            $res['EndDate'] = $this->endDate;
        }

        if (null !== $this->region) {
            $res['Region'] = $this->region;
        }

        if (null !== $this->reportDate) {
            $res['ReportDate'] = $this->reportDate;
        }

        if (null !== $this->reportId) {
            $res['ReportId'] = $this->reportId;
        }

        if (null !== $this->reportLanguage) {
            $res['ReportLanguage'] = $this->reportLanguage;
        }

        if (null !== $this->reportType) {
            $res['ReportType'] = $this->reportType;
        }

        if (null !== $this->sections) {
            if (\is_array($this->sections)) {
                $res['Sections'] = [];
                $n1 = 0;
                foreach ($this->sections as $item1) {
                    $res['Sections'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->startDate) {
            $res['StartDate'] = $this->startDate;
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
        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['EndDate'])) {
            $model->endDate = $map['EndDate'];
        }

        if (isset($map['Region'])) {
            $model->region = $map['Region'];
        }

        if (isset($map['ReportDate'])) {
            $model->reportDate = $map['ReportDate'];
        }

        if (isset($map['ReportId'])) {
            $model->reportId = $map['ReportId'];
        }

        if (isset($map['ReportLanguage'])) {
            $model->reportLanguage = $map['ReportLanguage'];
        }

        if (isset($map['ReportType'])) {
            $model->reportType = $map['ReportType'];
        }

        if (isset($map['Sections'])) {
            if (!empty($map['Sections'])) {
                $model->sections = [];
                $n1 = 0;
                foreach ($map['Sections'] as $item1) {
                    $model->sections[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['StartDate'])) {
            $model->startDate = $map['StartDate'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
