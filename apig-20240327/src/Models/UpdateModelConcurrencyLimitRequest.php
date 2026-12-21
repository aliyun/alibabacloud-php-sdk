<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\UpdateModelConcurrencyLimitRequest\consumerGroups;
use AlibabaCloud\SDK\APIG\V20240327\Models\UpdateModelConcurrencyLimitRequest\consumers;

class UpdateModelConcurrencyLimitRequest extends Model
{
    /**
     * @var consumerGroups[]
     */
    public $consumerGroups;

    /**
     * @var consumers[]
     */
    public $consumers;

    /**
     * @var int
     */
    public $expectedRevision;

    /**
     * @var int
     */
    public $globalConcurrency;
    protected $_name = [
        'consumerGroups' => 'consumerGroups',
        'consumers' => 'consumers',
        'expectedRevision' => 'expectedRevision',
        'globalConcurrency' => 'globalConcurrency',
    ];

    public function validate()
    {
        if (\is_array($this->consumerGroups)) {
            Model::validateArray($this->consumerGroups);
        }
        if (\is_array($this->consumers)) {
            Model::validateArray($this->consumers);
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

        if (null !== $this->consumers) {
            if (\is_array($this->consumers)) {
                $res['consumers'] = [];
                $n1 = 0;
                foreach ($this->consumers as $item1) {
                    $res['consumers'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->expectedRevision) {
            $res['expectedRevision'] = $this->expectedRevision;
        }

        if (null !== $this->globalConcurrency) {
            $res['globalConcurrency'] = $this->globalConcurrency;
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

        if (isset($map['consumers'])) {
            if (!empty($map['consumers'])) {
                $model->consumers = [];
                $n1 = 0;
                foreach ($map['consumers'] as $item1) {
                    $model->consumers[$n1] = consumers::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['expectedRevision'])) {
            $model->expectedRevision = $map['expectedRevision'];
        }

        if (isset($map['globalConcurrency'])) {
            $model->globalConcurrency = $map['globalConcurrency'];
        }

        return $model;
    }
}
