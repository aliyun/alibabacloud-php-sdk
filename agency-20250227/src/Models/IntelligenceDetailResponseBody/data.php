<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models\IntelligenceDetailResponseBody;

use AlibabaCloud\Dara\Model;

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
     * @var string
     */
    public $feedbackInfo;

    /**
     * @var string
     */
    public $feedbackOperator;

    /**
     * @var string
     */
    public $feedbackStatus;

    /**
     * @var string
     */
    public $feedbackTime;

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
     * @var string
     */
    public $latestIntelligenceTime;

    /**
     * @var string
     */
    public $opportunityId;

    /**
     * @var string
     */
    public $opportunityName;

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
        'feedbackInfo' => 'FeedbackInfo',
        'feedbackOperator' => 'FeedbackOperator',
        'feedbackStatus' => 'FeedbackStatus',
        'feedbackTime' => 'FeedbackTime',
        'followDays' => 'FollowDays',
        'gmtCreate' => 'GmtCreate',
        'groupId' => 'GroupId',
        'groupStatus' => 'GroupStatus',
        'intelligenceCount' => 'IntelligenceCount',
        'latestIntelligenceTime' => 'LatestIntelligenceTime',
        'opportunityId' => 'OpportunityId',
        'opportunityName' => 'OpportunityName',
        'partnerPk' => 'PartnerPk',
        'uid' => 'Uid',
    ];

    public function validate()
    {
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

        if (null !== $this->feedbackInfo) {
            $res['FeedbackInfo'] = $this->feedbackInfo;
        }

        if (null !== $this->feedbackOperator) {
            $res['FeedbackOperator'] = $this->feedbackOperator;
        }

        if (null !== $this->feedbackStatus) {
            $res['FeedbackStatus'] = $this->feedbackStatus;
        }

        if (null !== $this->feedbackTime) {
            $res['FeedbackTime'] = $this->feedbackTime;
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

        if (null !== $this->latestIntelligenceTime) {
            $res['LatestIntelligenceTime'] = $this->latestIntelligenceTime;
        }

        if (null !== $this->opportunityId) {
            $res['OpportunityId'] = $this->opportunityId;
        }

        if (null !== $this->opportunityName) {
            $res['OpportunityName'] = $this->opportunityName;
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

        if (isset($map['FeedbackInfo'])) {
            $model->feedbackInfo = $map['FeedbackInfo'];
        }

        if (isset($map['FeedbackOperator'])) {
            $model->feedbackOperator = $map['FeedbackOperator'];
        }

        if (isset($map['FeedbackStatus'])) {
            $model->feedbackStatus = $map['FeedbackStatus'];
        }

        if (isset($map['FeedbackTime'])) {
            $model->feedbackTime = $map['FeedbackTime'];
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

        if (isset($map['LatestIntelligenceTime'])) {
            $model->latestIntelligenceTime = $map['LatestIntelligenceTime'];
        }

        if (isset($map['OpportunityId'])) {
            $model->opportunityId = $map['OpportunityId'];
        }

        if (isset($map['OpportunityName'])) {
            $model->opportunityName = $map['OpportunityName'];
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
