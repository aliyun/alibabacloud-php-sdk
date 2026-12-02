<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeRecoveryPointsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeRecoveryPointsResponseBody\recoveryPoints\recoveryPoint;

class recoveryPoints extends Model
{
    /**
     * @var recoveryPoint[]
     */
    public $recoveryPoint;
    protected $_name = [
        'recoveryPoint' => 'recoveryPoint',
    ];

    public function validate()
    {
        if (\is_array($this->recoveryPoint)) {
            Model::validateArray($this->recoveryPoint);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->recoveryPoint) {
            if (\is_array($this->recoveryPoint)) {
                $res['recoveryPoint'] = [];
                $n1 = 0;
                foreach ($this->recoveryPoint as $item1) {
                    $res['recoveryPoint'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['recoveryPoint'])) {
            if (!empty($map['recoveryPoint'])) {
                $model->recoveryPoint = [];
                $n1 = 0;
                foreach ($map['recoveryPoint'] as $item1) {
                    $model->recoveryPoint[$n1] = recoveryPoint::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
