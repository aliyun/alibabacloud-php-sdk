<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\GetFeedbackInfoResponseBody;

use AlibabaCloud\Dara\Model;

class feedbackInfo extends Model
{
    /**
     * @var string[]
     */
    public $attachments;

    /**
     * @var string
     */
    public $content;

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
     * @var string[]
     */
    public $userAttachments;
    protected $_name = [
        'attachments' => 'Attachments',
        'content' => 'Content',
        'createTime' => 'CreateTime',
        'feedbackId' => 'FeedbackId',
        'readStatus' => 'ReadStatus',
        'resultUserMessage' => 'ResultUserMessage',
        'status' => 'Status',
        'userAttachments' => 'UserAttachments',
    ];

    public function validate()
    {
        if (\is_array($this->attachments)) {
            Model::validateArray($this->attachments);
        }
        if (\is_array($this->userAttachments)) {
            Model::validateArray($this->userAttachments);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attachments) {
            if (\is_array($this->attachments)) {
                $res['Attachments'] = [];
                $n1 = 0;
                foreach ($this->attachments as $item1) {
                    $res['Attachments'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->content) {
            $res['Content'] = $this->content;
        }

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

        if (null !== $this->userAttachments) {
            if (\is_array($this->userAttachments)) {
                $res['UserAttachments'] = [];
                $n1 = 0;
                foreach ($this->userAttachments as $item1) {
                    $res['UserAttachments'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['Attachments'])) {
            if (!empty($map['Attachments'])) {
                $model->attachments = [];
                $n1 = 0;
                foreach ($map['Attachments'] as $item1) {
                    $model->attachments[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Content'])) {
            $model->content = $map['Content'];
        }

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

        if (isset($map['UserAttachments'])) {
            if (!empty($map['UserAttachments'])) {
                $model->userAttachments = [];
                $n1 = 0;
                foreach ($map['UserAttachments'] as $item1) {
                    $model->userAttachments[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
