<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models\IntelligenceListResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Agency\V20250227\Models\IntelligenceListResponseBody\data\intelligenceList;

class data extends Model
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
    public $followDays;

    /**
     * @var string
     */
    public $gmtCreate;

    /**
     * @var int
     */
    public $groupId;

    /**
     * @var int
     */
    public $groupStatus;

    /**
     * @var int
     */
    public $intelligenceCount;

    /**
     * @var intelligenceList[]
     */
    public $intelligenceList;

    /**
     * @var string
     */
    public $latestIntelligenceTime;

    /**
     * @var int
     */
    public $partnerPk;

    /**
     * @var int
     */
    public $uid;
    protected $_name = [
        'accountName' => 'AccountName',
        'businessRelationType' => 'BusinessRelationType',
        'customerName' => 'CustomerName',
        'employeeAccountName' => 'EmployeeAccountName',
        'followDays' => 'FollowDays',
        'gmtCreate' => 'GmtCreate',
        'groupId' => 'GroupId',
        'groupStatus' => 'GroupStatus',
        'intelligenceCount' => 'IntelligenceCount',
        'intelligenceList' => 'IntelligenceList',
        'latestIntelligenceTime' => 'LatestIntelligenceTime',
        'partnerPk' => 'PartnerPk',
        'uid' => 'Uid',
    ];

    public function validate()
    {
        if (\is_array($this->intelligenceList)) {
            Model::validateArray($this->intelligenceList);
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

        if (null !== $this->followDays) {
            $res['FollowDays'] = $this->followDays;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->groupId) {
            $res['GroupId'] = $this->groupId;
        }

        if (null !== $this->groupStatus) {
            $res['GroupStatus'] = $this->groupStatus;
        }

        if (null !== $this->intelligenceCount) {
            $res['IntelligenceCount'] = $this->intelligenceCount;
        }

        if (null !== $this->intelligenceList) {
            if (\is_array($this->intelligenceList)) {
                $res['IntelligenceList'] = [];
                $n1 = 0;
                foreach ($this->intelligenceList as $item1) {
                    $res['IntelligenceList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->latestIntelligenceTime) {
            $res['LatestIntelligenceTime'] = $this->latestIntelligenceTime;
        }

        if (null !== $this->partnerPk) {
            $res['PartnerPk'] = $this->partnerPk;
        }

        if (null !== $this->uid) {
            $res['Uid'] = $this->uid;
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

        if (isset($map['FollowDays'])) {
            $model->followDays = $map['FollowDays'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['GroupId'])) {
            $model->groupId = $map['GroupId'];
        }

        if (isset($map['GroupStatus'])) {
            $model->groupStatus = $map['GroupStatus'];
        }

        if (isset($map['IntelligenceCount'])) {
            $model->intelligenceCount = $map['IntelligenceCount'];
        }

        if (isset($map['IntelligenceList'])) {
            if (!empty($map['IntelligenceList'])) {
                $model->intelligenceList = [];
                $n1 = 0;
                foreach ($map['IntelligenceList'] as $item1) {
                    $model->intelligenceList[$n1] = intelligenceList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['LatestIntelligenceTime'])) {
            $model->latestIntelligenceTime = $map['LatestIntelligenceTime'];
        }

        if (isset($map['PartnerPk'])) {
            $model->partnerPk = $map['PartnerPk'];
        }

        if (isset($map['Uid'])) {
            $model->uid = $map['Uid'];
        }

        return $model;
    }
}
