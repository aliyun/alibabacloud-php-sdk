<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models;

use AlibabaCloud\Dara\Model;

class GetAgentUsageOverviewRequest extends Model
{
    /**
     * @var string
     */
    public $groupBy;

    /**
     * @var string
     */
    public $month;
    protected $_name = [
        'groupBy' => 'GroupBy',
        'month' => 'Month',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->groupBy) {
            $res['GroupBy'] = $this->groupBy;
        }

        if (null !== $this->month) {
            $res['Month'] = $this->month;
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
        if (isset($map['GroupBy'])) {
            $model->groupBy = $map['GroupBy'];
        }

        if (isset($map['Month'])) {
            $model->month = $map['Month'];
        }

        return $model;
    }
}
