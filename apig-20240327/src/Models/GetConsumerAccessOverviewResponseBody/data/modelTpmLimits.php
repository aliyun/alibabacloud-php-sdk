<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\GetConsumerAccessOverviewResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\GetConsumerAccessOverviewResponseBody\data\modelTpmLimits\consumerGroups;

class modelTpmLimits extends Model
{
    /**
     * @var consumerGroups[]
     */
    public $consumerGroups;

    /**
     * @var int
     */
    public $consumerTpm;

    /**
     * @var int
     */
    public $effectiveTpm;

    /**
     * @var int
     */
    public $globalTpm;

    /**
     * @var string
     */
    public $modelId;
    protected $_name = [
        'consumerGroups' => 'consumerGroups',
        'consumerTpm' => 'consumerTpm',
        'effectiveTpm' => 'effectiveTpm',
        'globalTpm' => 'globalTpm',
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

        if (null !== $this->consumerTpm) {
            $res['consumerTpm'] = $this->consumerTpm;
        }

        if (null !== $this->effectiveTpm) {
            $res['effectiveTpm'] = $this->effectiveTpm;
        }

        if (null !== $this->globalTpm) {
            $res['globalTpm'] = $this->globalTpm;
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

        if (isset($map['consumerTpm'])) {
            $model->consumerTpm = $map['consumerTpm'];
        }

        if (isset($map['effectiveTpm'])) {
            $model->effectiveTpm = $map['effectiveTpm'];
        }

        if (isset($map['globalTpm'])) {
            $model->globalTpm = $map['globalTpm'];
        }

        if (isset($map['modelId'])) {
            $model->modelId = $map['modelId'];
        }

        return $model;
    }
}
