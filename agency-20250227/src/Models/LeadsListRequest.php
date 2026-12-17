<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models;

use AlibabaCloud\Dara\Model;

class LeadsListRequest extends Model
{
    /**
     * @var string
     */
    public $assignedEmpId;

    /**
     * @var int
     */
    public $businessRelationType;

    /**
     * @var string
     */
    public $customerName;

    /**
     * @var int
     */
    public $gmtCreateEnd;

    /**
     * @var int
     */
    public $gmtCreateStart;

    /**
     * @var int
     */
    public $gmtProtectionEndEnd;

    /**
     * @var int
     */
    public $gmtProtectionEndStart;

    /**
     * @var string
     */
    public $leadsName;

    /**
     * @var int
     */
    public $leadsStatus;

    /**
     * @var string
     */
    public $leadsTag;

    /**
     * @var string
     */
    public $orderDirection;

    /**
     * @var string
     */
    public $orderField;

    /**
     * @var int
     */
    public $pageNo;

    /**
     * @var int
     */
    public $pageSize;
    protected $_name = [
        'assignedEmpId' => 'AssignedEmpId',
        'businessRelationType' => 'BusinessRelationType',
        'customerName' => 'CustomerName',
        'gmtCreateEnd' => 'GmtCreateEnd',
        'gmtCreateStart' => 'GmtCreateStart',
        'gmtProtectionEndEnd' => 'GmtProtectionEndEnd',
        'gmtProtectionEndStart' => 'GmtProtectionEndStart',
        'leadsName' => 'LeadsName',
        'leadsStatus' => 'LeadsStatus',
        'leadsTag' => 'LeadsTag',
        'orderDirection' => 'OrderDirection',
        'orderField' => 'OrderField',
        'pageNo' => 'PageNo',
        'pageSize' => 'PageSize',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assignedEmpId) {
            $res['AssignedEmpId'] = $this->assignedEmpId;
        }

        if (null !== $this->businessRelationType) {
            $res['BusinessRelationType'] = $this->businessRelationType;
        }

        if (null !== $this->customerName) {
            $res['CustomerName'] = $this->customerName;
        }

        if (null !== $this->gmtCreateEnd) {
            $res['GmtCreateEnd'] = $this->gmtCreateEnd;
        }

        if (null !== $this->gmtCreateStart) {
            $res['GmtCreateStart'] = $this->gmtCreateStart;
        }

        if (null !== $this->gmtProtectionEndEnd) {
            $res['GmtProtectionEndEnd'] = $this->gmtProtectionEndEnd;
        }

        if (null !== $this->gmtProtectionEndStart) {
            $res['GmtProtectionEndStart'] = $this->gmtProtectionEndStart;
        }

        if (null !== $this->leadsName) {
            $res['LeadsName'] = $this->leadsName;
        }

        if (null !== $this->leadsStatus) {
            $res['LeadsStatus'] = $this->leadsStatus;
        }

        if (null !== $this->leadsTag) {
            $res['LeadsTag'] = $this->leadsTag;
        }

        if (null !== $this->orderDirection) {
            $res['OrderDirection'] = $this->orderDirection;
        }

        if (null !== $this->orderField) {
            $res['OrderField'] = $this->orderField;
        }

        if (null !== $this->pageNo) {
            $res['PageNo'] = $this->pageNo;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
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
        if (isset($map['AssignedEmpId'])) {
            $model->assignedEmpId = $map['AssignedEmpId'];
        }

        if (isset($map['BusinessRelationType'])) {
            $model->businessRelationType = $map['BusinessRelationType'];
        }

        if (isset($map['CustomerName'])) {
            $model->customerName = $map['CustomerName'];
        }

        if (isset($map['GmtCreateEnd'])) {
            $model->gmtCreateEnd = $map['GmtCreateEnd'];
        }

        if (isset($map['GmtCreateStart'])) {
            $model->gmtCreateStart = $map['GmtCreateStart'];
        }

        if (isset($map['GmtProtectionEndEnd'])) {
            $model->gmtProtectionEndEnd = $map['GmtProtectionEndEnd'];
        }

        if (isset($map['GmtProtectionEndStart'])) {
            $model->gmtProtectionEndStart = $map['GmtProtectionEndStart'];
        }

        if (isset($map['LeadsName'])) {
            $model->leadsName = $map['LeadsName'];
        }

        if (isset($map['LeadsStatus'])) {
            $model->leadsStatus = $map['LeadsStatus'];
        }

        if (isset($map['LeadsTag'])) {
            $model->leadsTag = $map['LeadsTag'];
        }

        if (isset($map['OrderDirection'])) {
            $model->orderDirection = $map['OrderDirection'];
        }

        if (isset($map['OrderField'])) {
            $model->orderField = $map['OrderField'];
        }

        if (isset($map['PageNo'])) {
            $model->pageNo = $map['PageNo'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        return $model;
    }
}
