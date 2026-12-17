<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models;

use AlibabaCloud\Dara\Model;

class GetCustomerReportListRequest extends Model
{
    /**
     * @var int
     */
    public $applyType;

    /**
     * @var int
     */
    public $businessRelationType;

    /**
     * @var string
     */
    public $customerAccount;

    /**
     * @var int
     */
    public $customerPk;

    /**
     * @var int
     */
    public $pageNum;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var int
     */
    public $reportInvalidTimeEnd;

    /**
     * @var int
     */
    public $reportInvalidTimeStart;

    /**
     * @var string
     */
    public $reportName;

    /**
     * @var int
     */
    public $reportStatus;

    /**
     * @var int
     */
    public $reportTimeEnd;

    /**
     * @var int
     */
    public $reportTimeStart;

    /**
     * @var int
     */
    public $sceneType;

    /**
     * @var string
     */
    public $submittedByAccount;

    /**
     * @var string
     */
    public $submittedByName;
    protected $_name = [
        'applyType' => 'ApplyType',
        'businessRelationType' => 'BusinessRelationType',
        'customerAccount' => 'CustomerAccount',
        'customerPk' => 'CustomerPk',
        'pageNum' => 'PageNum',
        'pageSize' => 'PageSize',
        'reportInvalidTimeEnd' => 'ReportInvalidTimeEnd',
        'reportInvalidTimeStart' => 'ReportInvalidTimeStart',
        'reportName' => 'ReportName',
        'reportStatus' => 'ReportStatus',
        'reportTimeEnd' => 'ReportTimeEnd',
        'reportTimeStart' => 'ReportTimeStart',
        'sceneType' => 'SceneType',
        'submittedByAccount' => 'SubmittedByAccount',
        'submittedByName' => 'SubmittedByName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->applyType) {
            $res['ApplyType'] = $this->applyType;
        }

        if (null !== $this->businessRelationType) {
            $res['BusinessRelationType'] = $this->businessRelationType;
        }

        if (null !== $this->customerAccount) {
            $res['CustomerAccount'] = $this->customerAccount;
        }

        if (null !== $this->customerPk) {
            $res['CustomerPk'] = $this->customerPk;
        }

        if (null !== $this->pageNum) {
            $res['PageNum'] = $this->pageNum;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->reportInvalidTimeEnd) {
            $res['ReportInvalidTimeEnd'] = $this->reportInvalidTimeEnd;
        }

        if (null !== $this->reportInvalidTimeStart) {
            $res['ReportInvalidTimeStart'] = $this->reportInvalidTimeStart;
        }

        if (null !== $this->reportName) {
            $res['ReportName'] = $this->reportName;
        }

        if (null !== $this->reportStatus) {
            $res['ReportStatus'] = $this->reportStatus;
        }

        if (null !== $this->reportTimeEnd) {
            $res['ReportTimeEnd'] = $this->reportTimeEnd;
        }

        if (null !== $this->reportTimeStart) {
            $res['ReportTimeStart'] = $this->reportTimeStart;
        }

        if (null !== $this->sceneType) {
            $res['SceneType'] = $this->sceneType;
        }

        if (null !== $this->submittedByAccount) {
            $res['SubmittedByAccount'] = $this->submittedByAccount;
        }

        if (null !== $this->submittedByName) {
            $res['SubmittedByName'] = $this->submittedByName;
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
        if (isset($map['ApplyType'])) {
            $model->applyType = $map['ApplyType'];
        }

        if (isset($map['BusinessRelationType'])) {
            $model->businessRelationType = $map['BusinessRelationType'];
        }

        if (isset($map['CustomerAccount'])) {
            $model->customerAccount = $map['CustomerAccount'];
        }

        if (isset($map['CustomerPk'])) {
            $model->customerPk = $map['CustomerPk'];
        }

        if (isset($map['PageNum'])) {
            $model->pageNum = $map['PageNum'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['ReportInvalidTimeEnd'])) {
            $model->reportInvalidTimeEnd = $map['ReportInvalidTimeEnd'];
        }

        if (isset($map['ReportInvalidTimeStart'])) {
            $model->reportInvalidTimeStart = $map['ReportInvalidTimeStart'];
        }

        if (isset($map['ReportName'])) {
            $model->reportName = $map['ReportName'];
        }

        if (isset($map['ReportStatus'])) {
            $model->reportStatus = $map['ReportStatus'];
        }

        if (isset($map['ReportTimeEnd'])) {
            $model->reportTimeEnd = $map['ReportTimeEnd'];
        }

        if (isset($map['ReportTimeStart'])) {
            $model->reportTimeStart = $map['ReportTimeStart'];
        }

        if (isset($map['SceneType'])) {
            $model->sceneType = $map['SceneType'];
        }

        if (isset($map['SubmittedByAccount'])) {
            $model->submittedByAccount = $map['SubmittedByAccount'];
        }

        if (isset($map['SubmittedByName'])) {
            $model->submittedByName = $map['SubmittedByName'];
        }

        return $model;
    }
}
