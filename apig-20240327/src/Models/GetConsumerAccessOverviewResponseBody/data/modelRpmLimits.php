<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\GetConsumerAccessOverviewResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\GetConsumerAccessOverviewResponseBody\data\modelRpmLimits\consumerGroups;

class modelRpmLimits extends Model
{
    /**
     * @var consumerGroups[]
     */
    public $consumerGroups;

    /**
     * @var int
     */
    public $consumerRpm;

    /**
     * @var int
     */
    public $effectiveRpm;

    /**
     * @var int
     */
    public $globalRpm;

    /**
     * @var string
     */
    public $modelId;
    protected $_name = [
        'consumerGroups' => 'consumerGroups',
        'consumerRpm' => 'consumerRpm',
        'effectiveRpm' => 'effectiveRpm',
        'globalRpm' => 'globalRpm',
        'modelId' => 'modelId',
    ];

    public function validate()
    {
        if (\is_array($this->consumerGroups)) {
            Model::validateArray($this->consumerGroups);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->consumerGroups) {
            if (\is_array($this->consumerGroups)) {
                $res['consumerGroups'] = [];
                $n1 = 0;
                foreach ($this->consumerGroups as $item1) {
                    $res['consumerGroups'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->consumerRpm) {
            $res['consumerRpm'] = $this->consumerRpm;
        }

        if (null !== $this->effectiveRpm) {
            $res['effectiveRpm'] = $this->effectiveRpm;
        }

        if (null !== $this->globalRpm) {
            $res['globalRpm'] = $this->globalRpm;
        }

        if (null !== $this->modelId) {
            $res['modelId'] = $this->modelId;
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
        if (isset($map['consumerGroups'])) {
            if (!empty($map['consumerGroups'])) {
                $model->consumerGroups = [];
                $n1 = 0;
                foreach ($map['consumerGroups'] as $item1) {
                    $model->consumerGroups[$n1] = consumerGroups::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['consumerRpm'])) {
            $model->consumerRpm = $map['consumerRpm'];
        }

        if (isset($map['effectiveRpm'])) {
            $model->effectiveRpm = $map['effectiveRpm'];
        }

        if (isset($map['globalRpm'])) {
            $model->globalRpm = $map['globalRpm'];
        }

        if (isset($map['modelId'])) {
            $model->modelId = $map['modelId'];
        }

        return $model;
    }
}
