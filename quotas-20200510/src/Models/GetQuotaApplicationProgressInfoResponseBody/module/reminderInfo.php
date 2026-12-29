<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Quotas\V20200510\Models\GetQuotaApplicationProgressInfoResponseBody\module;

use AlibabaCloud\Dara\Model;

class reminderInfo extends Model
{
    /**
     * @var bool
     */
    public $canRemind;

    /**
     * @var string
     */
    public $nextRemindTime;

    /**
     * @var string
     */
    public $reason;
    protected $_name = [
        'canRemind' => 'CanRemind',
        'nextRemindTime' => 'NextRemindTime',
        'reason' => 'Reason',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->canRemind) {
            $res['CanRemind'] = $this->canRemind;
        }

        if (null !== $this->nextRemindTime) {
            $res['NextRemindTime'] = $this->nextRemindTime;
        }

        if (null !== $this->reason) {
            $res['Reason'] = $this->reason;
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
        if (isset($map['CanRemind'])) {
            $model->canRemind = $map['CanRemind'];
        }

        if (isset($map['NextRemindTime'])) {
            $model->nextRemindTime = $map['NextRemindTime'];
        }

        if (isset($map['Reason'])) {
            $model->reason = $map['Reason'];
        }

        return $model;
    }
}
