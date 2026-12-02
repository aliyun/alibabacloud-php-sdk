<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wyota\V20210420\Models;

use AlibabaCloud\Dara\Model;

class CloseFeedbackIssueRequest extends Model
{
    /**
     * @var string
     */
    public $closeReason;

    /**
     * @var int
     */
    public $issueId;
    protected $_name = [
        'closeReason' => 'CloseReason',
        'issueId' => 'IssueId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->closeReason) {
            $res['CloseReason'] = $this->closeReason;
        }

        if (null !== $this->issueId) {
            $res['IssueId'] = $this->issueId;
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
        if (isset($map['CloseReason'])) {
            $model->closeReason = $map['CloseReason'];
        }

        if (isset($map['IssueId'])) {
            $model->issueId = $map['IssueId'];
        }

        return $model;
    }
}
