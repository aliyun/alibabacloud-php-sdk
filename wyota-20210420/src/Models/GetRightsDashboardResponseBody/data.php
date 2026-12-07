<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wyota\V20210420\Models\GetRightsDashboardResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var int
     */
    public $activateFailedCount;

    /**
     * @var int
     */
    public $nearExpireCount;

    /**
     * @var int
     */
    public $waitActivateCount;
    protected $_name = [
        'activateFailedCount' => 'ActivateFailedCount',
        'nearExpireCount' => 'NearExpireCount',
        'waitActivateCount' => 'WaitActivateCount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->activateFailedCount) {
            $res['ActivateFailedCount'] = $this->activateFailedCount;
        }

        if (null !== $this->nearExpireCount) {
            $res['NearExpireCount'] = $this->nearExpireCount;
        }

        if (null !== $this->waitActivateCount) {
            $res['WaitActivateCount'] = $this->waitActivateCount;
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
        if (isset($map['ActivateFailedCount'])) {
            $model->activateFailedCount = $map['ActivateFailedCount'];
        }

        if (isset($map['NearExpireCount'])) {
            $model->nearExpireCount = $map['NearExpireCount'];
        }

        if (isset($map['WaitActivateCount'])) {
            $model->waitActivateCount = $map['WaitActivateCount'];
        }

        return $model;
    }
}
