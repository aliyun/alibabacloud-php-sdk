<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models;

use AlibabaCloud\Dara\Model;

class CleanRoomReview extends Model
{
    /**
     * @var string
     */
    public $comment;

    /**
     * @var int
     */
    public $createdAt;

    /**
     * @var string
     */
    public $decision;

    /**
     * @var string
     */
    public $reviewerAlias;

    /**
     * @var int
     */
    public $revision;
    protected $_name = [
        'comment' => 'comment',
        'createdAt' => 'createdAt',
        'decision' => 'decision',
        'reviewerAlias' => 'reviewerAlias',
        'revision' => 'revision',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->comment) {
            $res['comment'] = $this->comment;
        }

        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->decision) {
            $res['decision'] = $this->decision;
        }

        if (null !== $this->reviewerAlias) {
            $res['reviewerAlias'] = $this->reviewerAlias;
        }

        if (null !== $this->revision) {
            $res['revision'] = $this->revision;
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
        if (isset($map['comment'])) {
            $model->comment = $map['comment'];
        }

        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['decision'])) {
            $model->decision = $map['decision'];
        }

        if (isset($map['reviewerAlias'])) {
            $model->reviewerAlias = $map['reviewerAlias'];
        }

        if (isset($map['revision'])) {
            $model->revision = $map['revision'];
        }

        return $model;
    }
}
