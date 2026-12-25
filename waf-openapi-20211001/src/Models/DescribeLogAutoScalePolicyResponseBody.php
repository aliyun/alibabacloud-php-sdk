<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wafopenapi\V20211001\Models;

use AlibabaCloud\Dara\Model;

class DescribeLogAutoScalePolicyResponseBody extends Model
{
    /**
     * @var bool
     */
    public $expandEnabled;

    /**
     * @var float
     */
    public $expandMaxCapacityTB;

    /**
     * @var float
     */
    public $expandStepTB;

    /**
     * @var int
     */
    public $expandThresholdPercent;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'expandEnabled' => 'ExpandEnabled',
        'expandMaxCapacityTB' => 'ExpandMaxCapacityTB',
        'expandStepTB' => 'ExpandStepTB',
        'expandThresholdPercent' => 'ExpandThresholdPercent',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->expandEnabled) {
            $res['ExpandEnabled'] = $this->expandEnabled;
        }

        if (null !== $this->expandMaxCapacityTB) {
            $res['ExpandMaxCapacityTB'] = $this->expandMaxCapacityTB;
        }

        if (null !== $this->expandStepTB) {
            $res['ExpandStepTB'] = $this->expandStepTB;
        }

        if (null !== $this->expandThresholdPercent) {
            $res['ExpandThresholdPercent'] = $this->expandThresholdPercent;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['ExpandEnabled'])) {
            $model->expandEnabled = $map['ExpandEnabled'];
        }

        if (isset($map['ExpandMaxCapacityTB'])) {
            $model->expandMaxCapacityTB = $map['ExpandMaxCapacityTB'];
        }

        if (isset($map['ExpandStepTB'])) {
            $model->expandStepTB = $map['ExpandStepTB'];
        }

        if (isset($map['ExpandThresholdPercent'])) {
            $model->expandThresholdPercent = $map['ExpandThresholdPercent'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
