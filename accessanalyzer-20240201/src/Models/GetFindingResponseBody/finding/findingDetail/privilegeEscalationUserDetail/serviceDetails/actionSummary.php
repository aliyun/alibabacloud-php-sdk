<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\privilegeEscalationUserDetail\serviceDetails;

use AlibabaCloud\Dara\Model;

class actionSummary extends Model
{
    /**
     * @var int
     */
    public $accessed;

    /**
     * @var int
     */
    public $granted;
    protected $_name = [
        'accessed' => 'Accessed',
        'granted' => 'Granted',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessed) {
            $res['Accessed'] = $this->accessed;
        }

        if (null !== $this->granted) {
            $res['Granted'] = $this->granted;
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
        if (isset($map['Accessed'])) {
            $model->accessed = $map['Accessed'];
        }

        if (isset($map['Granted'])) {
            $model->granted = $map['Granted'];
        }

        return $model;
    }
}
