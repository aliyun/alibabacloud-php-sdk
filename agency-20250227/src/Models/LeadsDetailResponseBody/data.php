<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models\LeadsDetailResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $assignedEmpId;

    /**
     * @var string
     */
    public $assignedEmpName;

    /**
     * @var int
     */
    public $cid;

    /**
     * @var string
     */
    public $customerName;

    /**
     * @var int
     */
    public $gmtCreate;

    /**
     * @var int
     */
    public $gmtLastOperate;

    /**
     * @var int
     */
    public $gmtProtectionEnd;

    /**
     * @var int
     */
    public $id;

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
     * @var int
     */
    public $leadsType;

    /**
     * @var string
     */
    public $operatorName;

    /**
     * @var string
     */
    public $recommendReason;
    protected $_name = [
        'assignedEmpId' => 'AssignedEmpId',
        'assignedEmpName' => 'AssignedEmpName',
        'cid' => 'Cid',
        'customerName' => 'CustomerName',
        'gmtCreate' => 'GmtCreate',
        'gmtLastOperate' => 'GmtLastOperate',
        'gmtProtectionEnd' => 'GmtProtectionEnd',
        'id' => 'Id',
        'leadsName' => 'LeadsName',
        'leadsStatus' => 'LeadsStatus',
        'leadsTag' => 'LeadsTag',
        'leadsType' => 'LeadsType',
        'operatorName' => 'OperatorName',
        'recommendReason' => 'RecommendReason',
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

        if (null !== $this->assignedEmpName) {
            $res['AssignedEmpName'] = $this->assignedEmpName;
        }

        if (null !== $this->cid) {
            $res['Cid'] = $this->cid;
        }

        if (null !== $this->customerName) {
            $res['CustomerName'] = $this->customerName;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtLastOperate) {
            $res['GmtLastOperate'] = $this->gmtLastOperate;
        }

        if (null !== $this->gmtProtectionEnd) {
            $res['GmtProtectionEnd'] = $this->gmtProtectionEnd;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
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

        if (null !== $this->leadsType) {
            $res['LeadsType'] = $this->leadsType;
        }

        if (null !== $this->operatorName) {
            $res['OperatorName'] = $this->operatorName;
        }

        if (null !== $this->recommendReason) {
            $res['RecommendReason'] = $this->recommendReason;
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

        if (isset($map['AssignedEmpName'])) {
            $model->assignedEmpName = $map['AssignedEmpName'];
        }

        if (isset($map['Cid'])) {
            $model->cid = $map['Cid'];
        }

        if (isset($map['CustomerName'])) {
            $model->customerName = $map['CustomerName'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['GmtLastOperate'])) {
            $model->gmtLastOperate = $map['GmtLastOperate'];
        }

        if (isset($map['GmtProtectionEnd'])) {
            $model->gmtProtectionEnd = $map['GmtProtectionEnd'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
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

        if (isset($map['LeadsType'])) {
            $model->leadsType = $map['LeadsType'];
        }

        if (isset($map['OperatorName'])) {
            $model->operatorName = $map['OperatorName'];
        }

        if (isset($map['RecommendReason'])) {
            $model->recommendReason = $map['RecommendReason'];
        }

        return $model;
    }
}
