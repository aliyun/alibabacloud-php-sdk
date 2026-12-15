<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListSourceModelsResponseBody\sourceModels;

class ListSourceModelsResponseBody extends Model
{
    /**
     * @var int
     */
    public $count;

    /**
     * @var sourceModels[]
     */
    public $sourceModels;

    /**
     * @var int
     */
    public $total;
    protected $_name = [
        'count' => 'count',
        'sourceModels' => 'sourceModels',
        'total' => 'total',
    ];

    public function validate()
    {
        if (\is_array($this->sourceModels)) {
            Model::validateArray($this->sourceModels);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->count) {
            $res['count'] = $this->count;
        }

        if (null !== $this->sourceModels) {
            if (\is_array($this->sourceModels)) {
                $res['sourceModels'] = [];
                $n1 = 0;
                foreach ($this->sourceModels as $item1) {
                    $res['sourceModels'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->total) {
            $res['total'] = $this->total;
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
        if (isset($map['count'])) {
            $model->count = $map['count'];
        }

        if (isset($map['sourceModels'])) {
            if (!empty($map['sourceModels'])) {
                $model->sourceModels = [];
                $n1 = 0;
                foreach ($map['sourceModels'] as $item1) {
                    $model->sourceModels[$n1] = sourceModels::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['total'])) {
            $model->total = $map['total'];
        }

        return $model;
    }
}
