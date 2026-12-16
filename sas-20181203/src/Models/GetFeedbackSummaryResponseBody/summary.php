<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\GetFeedbackSummaryResponseBody;

use AlibabaCloud\Dara\Model;

class summary extends Model
{
    /**
     * @var int
     */
    public $unreadCount;
    protected $_name = [
        'unreadCount' => 'UnreadCount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->unreadCount) {
            $res['UnreadCount'] = $this->unreadCount;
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
        if (isset($map['UnreadCount'])) {
            $model->unreadCount = $map['UnreadCount'];
        }

        return $model;
    }
}
