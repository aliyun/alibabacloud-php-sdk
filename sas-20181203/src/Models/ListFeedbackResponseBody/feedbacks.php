<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\ListFeedbackResponseBody;

use AlibabaCloud\Dara\Model;

class feedbacks extends Model
{
    /**
     * @var int
     */
    public $createTime;

    /**
     * @var string
     */
    public $feedbackId;

    /**
     * @var int
     */
    public $readStatus;

    /**
     * @var string
     */
    public $resultUserMessage;

    /**
     * @var int
     */
    public $status;

    /**
     * @var string
     */
    public $userContent;
    protected $_name = [
        'createTime' => 'CreateTime',
        'feedbackId' => 'FeedbackId',
        'readStatus' => 'ReadStatus',
        'resultUserMessage' => 'ResultUserMessage',
        'status' => 'Status',
        'userContent' => 'UserContent',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->feedbackId) {
            $res['FeedbackId'] = $this->feedbackId;
        }

        if (null !== $this->readStatus) {
            $res['ReadStatus'] = $this->readStatus;
        }

        if (null !== $this->resultUserMessage) {
            $res['ResultUserMessage'] = $this->resultUserMessage;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->userContent) {
            $res['UserContent'] = $this->userContent;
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
        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['FeedbackId'])) {
            $model->feedbackId = $map['FeedbackId'];
        }

        if (isset($map['ReadStatus'])) {
            $model->readStatus = $map['ReadStatus'];
        }

        if (isset($map['ResultUserMessage'])) {
            $model->resultUserMessage = $map['ResultUserMessage'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['UserContent'])) {
            $model->userContent = $map['UserContent'];
        }

        return $model;
    }
}
