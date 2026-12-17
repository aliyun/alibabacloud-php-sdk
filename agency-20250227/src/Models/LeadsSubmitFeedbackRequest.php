<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models;

use AlibabaCloud\Dara\Model;

class LeadsSubmitFeedbackRequest extends Model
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
    public $leadsId;

    /**
     * @var int
     */
    public $leadsStatus;

    /**
     * @var string
     */
    public $noIntentionReason;
    protected $_name = [
        'feedbackInfo' => 'FeedbackInfo',
        'feedbackJson' => 'FeedbackJson',
        'leadsId' => 'LeadsId',
        'leadsStatus' => 'LeadsStatus',
        'noIntentionReason' => 'NoIntentionReason',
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

        if (null !== $this->leadsId) {
            $res['LeadsId'] = $this->leadsId;
        }

        if (null !== $this->leadsStatus) {
            $res['LeadsStatus'] = $this->leadsStatus;
        }

        if (null !== $this->noIntentionReason) {
            $res['NoIntentionReason'] = $this->noIntentionReason;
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

        if (isset($map['LeadsId'])) {
            $model->leadsId = $map['LeadsId'];
        }

        if (isset($map['LeadsStatus'])) {
            $model->leadsStatus = $map['LeadsStatus'];
        }

        if (isset($map['NoIntentionReason'])) {
            $model->noIntentionReason = $map['NoIntentionReason'];
        }

        return $model;
    }
}
