<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Paidlc\V20201203\Models;

use AlibabaCloud\Dara\Model;

class HotReplaceSpec extends Model
{
    /**
     * @var string[]
     */
    public $podNames;

    /**
     * @var int
     */
    public $preparationTimeoutSeconds;
    protected $_name = [
        'podNames' => 'PodNames',
        'preparationTimeoutSeconds' => 'PreparationTimeoutSeconds',
    ];

    public function validate()
    {
        if (\is_array($this->podNames)) {
            Model::validateArray($this->podNames);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->podNames) {
            if (\is_array($this->podNames)) {
                $res['PodNames'] = [];
                $n1 = 0;
                foreach ($this->podNames as $item1) {
                    $res['PodNames'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->preparationTimeoutSeconds) {
            $res['PreparationTimeoutSeconds'] = $this->preparationTimeoutSeconds;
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
        if (isset($map['PodNames'])) {
            if (!empty($map['PodNames'])) {
                $model->podNames = [];
                $n1 = 0;
                foreach ($map['PodNames'] as $item1) {
                    $model->podNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['PreparationTimeoutSeconds'])) {
            $model->preparationTimeoutSeconds = $map['PreparationTimeoutSeconds'];
        }

        return $model;
    }
}
