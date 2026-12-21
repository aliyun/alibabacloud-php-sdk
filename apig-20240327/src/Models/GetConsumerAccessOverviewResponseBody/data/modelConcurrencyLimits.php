<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\GetConsumerAccessOverviewResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\GetConsumerAccessOverviewResponseBody\data\modelConcurrencyLimits\consumerGroups;

class modelConcurrencyLimits extends Model
{
    /**
     * @var int
     */
    public $consumerConcurrency;

    /**
     * @var consumerGroups[]
     */
    public $consumerGroups;

    /**
     * @var int
     */
    public $effectiveConcurrency;

    /**
     * @var int
     */
    public $globalConcurrency;

    /**
     * @var string
     */
    public $modelId;

    /**
     * @var bool
     */
    public $pending;
    protected $_name = [
        'consumerConcurrency' => 'consumerConcurrency',
        'consumerGroups' => 'consumerGroups',
        'effectiveConcurrency' => 'effectiveConcurrency',
        'globalConcurrency' => 'globalConcurrency',
        'modelId' => 'modelId',
        'pending' => 'pending',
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
        if (null !== $this->consumerConcurrency) {
            $res['consumerConcurrency'] = $this->consumerConcurrency;
        }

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

        if (null !== $this->effectiveConcurrency) {
            $res['effectiveConcurrency'] = $this->effectiveConcurrency;
        }

        if (null !== $this->globalConcurrency) {
            $res['globalConcurrency'] = $this->globalConcurrency;
        }

        if (null !== $this->modelId) {
            $res['modelId'] = $this->modelId;
        }

        if (null !== $this->pending) {
            $res['pending'] = $this->pending;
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
        if (isset($map['consumerConcurrency'])) {
            $model->consumerConcurrency = $map['consumerConcurrency'];
        }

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

        if (isset($map['effectiveConcurrency'])) {
            $model->effectiveConcurrency = $map['effectiveConcurrency'];
        }

        if (isset($map['globalConcurrency'])) {
            $model->globalConcurrency = $map['globalConcurrency'];
        }

        if (isset($map['modelId'])) {
            $model->modelId = $map['modelId'];
        }

        if (isset($map['pending'])) {
            $model->pending = $map['pending'];
        }

        return $model;
    }
}
