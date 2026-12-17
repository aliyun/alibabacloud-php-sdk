<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models;

use AlibabaCloud\Dara\Model;

class IntelligenceFeedbackRequest extends Model
{
    /**
     * @var string
     */
    public $feedbackInfo;

    /**
     * @var string
     */
    public $feedbackJson;

    /**
     * @var int
     */
    public $groupId;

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
    public $targetStatus;
    protected $_name = [
        'feedbackInfo' => 'FeedbackInfo',
        'feedbackJson' => 'FeedbackJson',
        'groupId' => 'GroupId',
        'opportunityId' => 'OpportunityId',
        'opportunityName' => 'OpportunityName',
        'targetStatus' => 'TargetStatus',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->feedbackInfo) {
            $res['FeedbackInfo'] = $this->feedbackInfo;
        }

        if (null !== $this->feedbackJson) {
            $res['FeedbackJson'] = $this->feedbackJson;
        }

        if (null !== $this->groupId) {
            $res['GroupId'] = $this->groupId;
        }

        if (null !== $this->opportunityId) {
            $res['OpportunityId'] = $this->opportunityId;
        }

        if (null !== $this->opportunityName) {
            $res['OpportunityName'] = $this->opportunityName;
        }

        if (null !== $this->targetStatus) {
            $res['TargetStatus'] = $this->targetStatus;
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
        if (isset($map['FeedbackInfo'])) {
            $model->feedbackInfo = $map['FeedbackInfo'];
        }

        if (isset($map['FeedbackJson'])) {
            $model->feedbackJson = $map['FeedbackJson'];
        }

        if (isset($map['GroupId'])) {
            $model->groupId = $map['GroupId'];
        }

        if (isset($map['OpportunityId'])) {
            $model->opportunityId = $map['OpportunityId'];
        }

        if (isset($map['OpportunityName'])) {
            $model->opportunityName = $map['OpportunityName'];
        }

        if (isset($map['TargetStatus'])) {
            $model->targetStatus = $map['TargetStatus'];
        }

        return $model;
    }
}
