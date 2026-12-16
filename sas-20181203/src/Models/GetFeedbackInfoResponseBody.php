<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\GetFeedbackInfoResponseBody\feedbackInfo;

class GetFeedbackInfoResponseBody extends Model
{
    /**
     * @var feedbackInfo
     */
    public $feedbackInfo;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'feedbackInfo' => 'FeedbackInfo',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (null !== $this->feedbackInfo) {
            $this->feedbackInfo->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->feedbackInfo) {
            $res['FeedbackInfo'] = null !== $this->feedbackInfo ? $this->feedbackInfo->toArray($noStream) : $this->feedbackInfo;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
            $model->feedbackInfo = feedbackInfo::fromMap($map['FeedbackInfo']);
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
