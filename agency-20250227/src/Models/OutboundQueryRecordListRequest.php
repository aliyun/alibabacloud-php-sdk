<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models;

use AlibabaCloud\Dara\Model;

class OutboundQueryRecordListRequest extends Model
{
    /**
     * @var int
     */
    public $callStatus;

    /**
     * @var string
     */
    public $callTimeEnd;

    /**
     * @var string
     */
    public $callTimeStart;

    /**
     * @var string
     */
    public $callerName;

    /**
     * @var string
     */
    public $customerName;

    /**
     * @var string
     */
    public $language;

    /**
     * @var string
     */
    public $leadName;

    /**
     * @var int
     */
    public $pageNum;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $phoneLast4;

    /**
     * @var string
     */
    public $sortField;

    /**
     * @var string
     */
    public $sortOrder;

    /**
     * @var int
     */
    public $viewPartnerUid;

    /**
     * @var int
     */
    public $viewRamUid;
    protected $_name = [
        'callStatus' => 'CallStatus',
        'callTimeEnd' => 'CallTimeEnd',
        'callTimeStart' => 'CallTimeStart',
        'callerName' => 'CallerName',
        'customerName' => 'CustomerName',
        'language' => 'Language',
        'leadName' => 'LeadName',
        'pageNum' => 'PageNum',
        'pageSize' => 'PageSize',
        'phoneLast4' => 'PhoneLast4',
        'sortField' => 'SortField',
        'sortOrder' => 'SortOrder',
        'viewPartnerUid' => 'ViewPartnerUid',
        'viewRamUid' => 'ViewRamUid',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->callStatus) {
            $res['CallStatus'] = $this->callStatus;
        }

        if (null !== $this->callTimeEnd) {
            $res['CallTimeEnd'] = $this->callTimeEnd;
        }

        if (null !== $this->callTimeStart) {
            $res['CallTimeStart'] = $this->callTimeStart;
        }

        if (null !== $this->callerName) {
            $res['CallerName'] = $this->callerName;
        }

        if (null !== $this->customerName) {
            $res['CustomerName'] = $this->customerName;
        }

        if (null !== $this->language) {
            $res['Language'] = $this->language;
        }

        if (null !== $this->leadName) {
            $res['LeadName'] = $this->leadName;
        }

        if (null !== $this->pageNum) {
            $res['PageNum'] = $this->pageNum;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->phoneLast4) {
            $res['PhoneLast4'] = $this->phoneLast4;
        }

        if (null !== $this->sortField) {
            $res['SortField'] = $this->sortField;
        }

        if (null !== $this->sortOrder) {
            $res['SortOrder'] = $this->sortOrder;
        }

        if (null !== $this->viewPartnerUid) {
            $res['ViewPartnerUid'] = $this->viewPartnerUid;
        }

        if (null !== $this->viewRamUid) {
            $res['ViewRamUid'] = $this->viewRamUid;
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
        if (isset($map['CallStatus'])) {
            $model->callStatus = $map['CallStatus'];
        }

        if (isset($map['CallTimeEnd'])) {
            $model->callTimeEnd = $map['CallTimeEnd'];
        }

        if (isset($map['CallTimeStart'])) {
            $model->callTimeStart = $map['CallTimeStart'];
        }

        if (isset($map['CallerName'])) {
            $model->callerName = $map['CallerName'];
        }

        if (isset($map['CustomerName'])) {
            $model->customerName = $map['CustomerName'];
        }

        if (isset($map['Language'])) {
            $model->language = $map['Language'];
        }

        if (isset($map['LeadName'])) {
            $model->leadName = $map['LeadName'];
        }

        if (isset($map['PageNum'])) {
            $model->pageNum = $map['PageNum'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['PhoneLast4'])) {
            $model->phoneLast4 = $map['PhoneLast4'];
        }

        if (isset($map['SortField'])) {
            $model->sortField = $map['SortField'];
        }

        if (isset($map['SortOrder'])) {
            $model->sortOrder = $map['SortOrder'];
        }

        if (isset($map['ViewPartnerUid'])) {
            $model->viewPartnerUid = $map['ViewPartnerUid'];
        }

        if (isset($map['ViewRamUid'])) {
            $model->viewRamUid = $map['ViewRamUid'];
        }

        return $model;
    }
}
