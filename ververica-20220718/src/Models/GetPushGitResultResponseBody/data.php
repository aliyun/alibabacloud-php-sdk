<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ververica\V20220718\Models\GetPushGitResultResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $latestCommitId;

    /**
     * @var string
     */
    public $message;

    /**
     * @var bool
     */
    public $pushSuccess;

    /**
     * @var string
     */
    public $ticketStatus;
    protected $_name = [
        'latestCommitId' => 'latestCommitId',
        'message' => 'message',
        'pushSuccess' => 'pushSuccess',
        'ticketStatus' => 'ticketStatus',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->latestCommitId) {
            $res['latestCommitId'] = $this->latestCommitId;
        }

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->pushSuccess) {
            $res['pushSuccess'] = $this->pushSuccess;
        }

        if (null !== $this->ticketStatus) {
            $res['ticketStatus'] = $this->ticketStatus;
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
        if (isset($map['latestCommitId'])) {
            $model->latestCommitId = $map['latestCommitId'];
        }

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['pushSuccess'])) {
            $model->pushSuccess = $map['pushSuccess'];
        }

        if (isset($map['ticketStatus'])) {
            $model->ticketStatus = $map['ticketStatus'];
        }

        return $model;
    }
}
