<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models;

use AlibabaCloud\Dara\Model;

class VisitListRequest extends Model
{
    /**
     * @var string
     */
    public $creatorName;

    /**
     * @var string
     */
    public $customerName;

    /**
     * @var int
     */
    public $customerUid;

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
    public $status;

    /**
     * @var string
     */
    public $visitBeginDate;

    /**
     * @var string
     */
    public $visitEndDate;

    /**
     * @var int
     */
    public $visitId;
    protected $_name = [
        'creatorName' => 'CreatorName',
        'customerName' => 'CustomerName',
        'customerUid' => 'CustomerUid',
        'pageNum' => 'PageNum',
        'pageSize' => 'PageSize',
        'status' => 'Status',
        'visitBeginDate' => 'VisitBeginDate',
        'visitEndDate' => 'VisitEndDate',
        'visitId' => 'VisitId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->creatorName) {
            $res['CreatorName'] = $this->creatorName;
        }

        if (null !== $this->customerName) {
            $res['CustomerName'] = $this->customerName;
        }

        if (null !== $this->customerUid) {
            $res['CustomerUid'] = $this->customerUid;
        }

        if (null !== $this->pageNum) {
            $res['PageNum'] = $this->pageNum;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->visitBeginDate) {
            $res['VisitBeginDate'] = $this->visitBeginDate;
        }

        if (null !== $this->visitEndDate) {
            $res['VisitEndDate'] = $this->visitEndDate;
        }

        if (null !== $this->visitId) {
            $res['VisitId'] = $this->visitId;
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
        if (isset($map['CreatorName'])) {
            $model->creatorName = $map['CreatorName'];
        }

        if (isset($map['CustomerName'])) {
            $model->customerName = $map['CustomerName'];
        }

        if (isset($map['CustomerUid'])) {
            $model->customerUid = $map['CustomerUid'];
        }

        if (isset($map['PageNum'])) {
            $model->pageNum = $map['PageNum'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['VisitBeginDate'])) {
            $model->visitBeginDate = $map['VisitBeginDate'];
        }

        if (isset($map['VisitEndDate'])) {
            $model->visitEndDate = $map['VisitEndDate'];
        }

        if (isset($map['VisitId'])) {
            $model->visitId = $map['VisitId'];
        }

        return $model;
    }
}
