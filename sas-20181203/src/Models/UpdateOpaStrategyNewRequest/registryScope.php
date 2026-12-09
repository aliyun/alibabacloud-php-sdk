<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\UpdateOpaStrategyNewRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\UpdateOpaStrategyNewRequest\registryScope\exclude;
use AlibabaCloud\SDK\Sas\V20181203\Models\UpdateOpaStrategyNewRequest\registryScope\include_;

class registryScope extends Model
{
    /**
     * @var bool
     */
    public $clear;

    /**
     * @var exclude[]
     */
    public $exclude;

    /**
     * @var include_[]
     */
    public $include;
    protected $_name = [
        'clear' => 'Clear',
        'exclude' => 'Exclude',
        'include' => 'Include',
    ];

    public function validate()
    {
        if (\is_array($this->exclude)) {
            Model::validateArray($this->exclude);
        }
        if (\is_array($this->include)) {
            Model::validateArray($this->include);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clear) {
            $res['Clear'] = $this->clear;
        }

        if (null !== $this->exclude) {
            if (\is_array($this->exclude)) {
                $res['Exclude'] = [];
                $n1 = 0;
                foreach ($this->exclude as $item1) {
                    $res['Exclude'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->include) {
            if (\is_array($this->include)) {
                $res['Include'] = [];
                $n1 = 0;
                foreach ($this->include as $item1) {
                    $res['Include'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['Clear'])) {
            $model->clear = $map['Clear'];
        }

        if (isset($map['Exclude'])) {
            if (!empty($map['Exclude'])) {
                $model->exclude = [];
                $n1 = 0;
                foreach ($map['Exclude'] as $item1) {
                    $model->exclude[$n1] = exclude::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Include'])) {
            if (!empty($map['Include'])) {
                $model->include = [];
                $n1 = 0;
                foreach ($map['Include'] as $item1) {
                    $model->include[$n1] = include_::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
