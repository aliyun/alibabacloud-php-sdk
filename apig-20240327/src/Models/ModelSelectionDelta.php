<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models;

use AlibabaCloud\Dara\Model;

class ModelSelectionDelta extends Model
{
    /**
     * @var string[]
     */
    public $addModelCardIds;

    /**
     * @var string[]
     */
    public $addModelGroupIds;

    /**
     * @var string[]
     */
    public $closeModelCardIds;

    /**
     * @var string[]
     */
    public $removeModelCardIds;

    /**
     * @var string[]
     */
    public $removeModelGroupIds;
    protected $_name = [
        'addModelCardIds' => 'addModelCardIds',
        'addModelGroupIds' => 'addModelGroupIds',
        'closeModelCardIds' => 'closeModelCardIds',
        'removeModelCardIds' => 'removeModelCardIds',
        'removeModelGroupIds' => 'removeModelGroupIds',
    ];

    public function validate()
    {
        if (\is_array($this->addModelCardIds)) {
            Model::validateArray($this->addModelCardIds);
        }
        if (\is_array($this->addModelGroupIds)) {
            Model::validateArray($this->addModelGroupIds);
        }
        if (\is_array($this->closeModelCardIds)) {
            Model::validateArray($this->closeModelCardIds);
        }
        if (\is_array($this->removeModelCardIds)) {
            Model::validateArray($this->removeModelCardIds);
        }
        if (\is_array($this->removeModelGroupIds)) {
            Model::validateArray($this->removeModelGroupIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->addModelCardIds) {
            if (\is_array($this->addModelCardIds)) {
                $res['addModelCardIds'] = [];
                $n1 = 0;
                foreach ($this->addModelCardIds as $item1) {
                    $res['addModelCardIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->addModelGroupIds) {
            if (\is_array($this->addModelGroupIds)) {
                $res['addModelGroupIds'] = [];
                $n1 = 0;
                foreach ($this->addModelGroupIds as $item1) {
                    $res['addModelGroupIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->closeModelCardIds) {
            if (\is_array($this->closeModelCardIds)) {
                $res['closeModelCardIds'] = [];
                $n1 = 0;
                foreach ($this->closeModelCardIds as $item1) {
                    $res['closeModelCardIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->removeModelCardIds) {
            if (\is_array($this->removeModelCardIds)) {
                $res['removeModelCardIds'] = [];
                $n1 = 0;
                foreach ($this->removeModelCardIds as $item1) {
                    $res['removeModelCardIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->removeModelGroupIds) {
            if (\is_array($this->removeModelGroupIds)) {
                $res['removeModelGroupIds'] = [];
                $n1 = 0;
                foreach ($this->removeModelGroupIds as $item1) {
                    $res['removeModelGroupIds'][$n1] = $item1;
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
        if (isset($map['addModelCardIds'])) {
            if (!empty($map['addModelCardIds'])) {
                $model->addModelCardIds = [];
                $n1 = 0;
                foreach ($map['addModelCardIds'] as $item1) {
                    $model->addModelCardIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['addModelGroupIds'])) {
            if (!empty($map['addModelGroupIds'])) {
                $model->addModelGroupIds = [];
                $n1 = 0;
                foreach ($map['addModelGroupIds'] as $item1) {
                    $model->addModelGroupIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['closeModelCardIds'])) {
            if (!empty($map['closeModelCardIds'])) {
                $model->closeModelCardIds = [];
                $n1 = 0;
                foreach ($map['closeModelCardIds'] as $item1) {
                    $model->closeModelCardIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['removeModelCardIds'])) {
            if (!empty($map['removeModelCardIds'])) {
                $model->removeModelCardIds = [];
                $n1 = 0;
                foreach ($map['removeModelCardIds'] as $item1) {
                    $model->removeModelCardIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['removeModelGroupIds'])) {
            if (!empty($map['removeModelGroupIds'])) {
                $model->removeModelGroupIds = [];
                $n1 = 0;
                foreach ($map['removeModelGroupIds'] as $item1) {
                    $model->removeModelGroupIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
