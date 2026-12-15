<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class UpsertContextModelRequest extends Model
{
    /**
     * @var mixed[][]
     */
    public $elements;
    protected $_name = [
        'elements' => 'elements',
    ];

    public function validate()
    {
        if (\is_array($this->elements)) {
            Model::validateArray($this->elements);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->elements) {
            if (\is_array($this->elements)) {
                $res['elements'] = [];
                $n1 = 0;
                foreach ($this->elements as $item1) {
                    if (\is_array($item1)) {
                        $res['elements'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['elements'][$n1][$key2] = $value2;
                        }
                    }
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
        if (isset($map['elements'])) {
            if (!empty($map['elements'])) {
                $model->elements = [];
                $n1 = 0;
                foreach ($map['elements'] as $item1) {
                    if (!empty($item1)) {
                        $model->elements[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->elements[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
