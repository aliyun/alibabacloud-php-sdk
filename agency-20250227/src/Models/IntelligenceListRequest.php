<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models;

use AlibabaCloud\Dara\Model;

class IntelligenceListRequest extends Model
{
    /**
     * @var string
     */
    public $accountName;

    /**
     * @var int
     */
    public $businessRelationType;

    /**
     * @var string
     */
    public $customerName;

    /**
     * @var string
     */
    public $employeeAccountName;

    /**
     * @var int
     */
    public $followDaysMax;

    /**
     * @var int
     */
    public $followDaysMin;

    /**
     * @var string
     */
    public $gmtCreateEnd;

    /**
     * @var string
     */
    public $gmtCreateStart;

    /**
     * @var string
     */
    public $intelligenceName;

    /**
     * @var int[]
     */
    public $intelligenceStatusList;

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
        'accountName' => 'AccountName',
        'businessRelationType' => 'BusinessRelationType',
        'customerName' => 'CustomerName',
        'employeeAccountName' => 'EmployeeAccountName',
        'followDaysMax' => 'FollowDaysMax',
        'followDaysMin' => 'FollowDaysMin',
        'gmtCreateEnd' => 'GmtCreateEnd',
        'gmtCreateStart' => 'GmtCreateStart',
        'intelligenceName' => 'IntelligenceName',
        'intelligenceStatusList' => 'IntelligenceStatusList',
        'orderDirection' => 'OrderDirection',
        'orderField' => 'OrderField',
        'pageNo' => 'PageNo',
        'pageSize' => 'PageSize',
    ];

    public function validate()
    {
        if (\is_array($this->intelligenceStatusList)) {
            Model::validateArray($this->intelligenceStatusList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accountName) {
            $res['AccountName'] = $this->accountName;
        }

        if (null !== $this->businessRelationType) {
            $res['BusinessRelationType'] = $this->businessRelationType;
        }

        if (null !== $this->customerName) {
            $res['CustomerName'] = $this->customerName;
        }

        if (null !== $this->employeeAccountName) {
            $res['EmployeeAccountName'] = $this->employeeAccountName;
        }

        if (null !== $this->followDaysMax) {
            $res['FollowDaysMax'] = $this->followDaysMax;
        }

        if (null !== $this->followDaysMin) {
            $res['FollowDaysMin'] = $this->followDaysMin;
        }

        if (null !== $this->gmtCreateEnd) {
            $res['GmtCreateEnd'] = $this->gmtCreateEnd;
        }

        if (null !== $this->gmtCreateStart) {
            $res['GmtCreateStart'] = $this->gmtCreateStart;
        }

        if (null !== $this->intelligenceName) {
            $res['IntelligenceName'] = $this->intelligenceName;
        }

        if (null !== $this->intelligenceStatusList) {
            if (\is_array($this->intelligenceStatusList)) {
                $res['IntelligenceStatusList'] = [];
                $n1 = 0;
                foreach ($this->intelligenceStatusList as $item1) {
                    $res['IntelligenceStatusList'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['AccountName'])) {
            $model->accountName = $map['AccountName'];
        }

        if (isset($map['BusinessRelationType'])) {
            $model->businessRelationType = $map['BusinessRelationType'];
        }

        if (isset($map['CustomerName'])) {
            $model->customerName = $map['CustomerName'];
        }

        if (isset($map['EmployeeAccountName'])) {
            $model->employeeAccountName = $map['EmployeeAccountName'];
        }

        if (isset($map['FollowDaysMax'])) {
            $model->followDaysMax = $map['FollowDaysMax'];
        }

        if (isset($map['FollowDaysMin'])) {
            $model->followDaysMin = $map['FollowDaysMin'];
        }

        if (isset($map['GmtCreateEnd'])) {
            $model->gmtCreateEnd = $map['GmtCreateEnd'];
        }

        if (isset($map['GmtCreateStart'])) {
            $model->gmtCreateStart = $map['GmtCreateStart'];
        }

        if (isset($map['IntelligenceName'])) {
            $model->intelligenceName = $map['IntelligenceName'];
        }

        if (isset($map['IntelligenceStatusList'])) {
            if (!empty($map['IntelligenceStatusList'])) {
                $model->intelligenceStatusList = [];
                $n1 = 0;
                foreach ($map['IntelligenceStatusList'] as $item1) {
                    $model->intelligenceStatusList[$n1] = $item1;
                    ++$n1;
                }
            }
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
