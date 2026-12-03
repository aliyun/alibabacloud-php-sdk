<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ververica\V20220718\Models;

use AlibabaCloud\Dara\Model;

class InvokeAiFunctionAsyncRequest extends Model
{
    /**
     * @var string
     */
    public $functionVersion;

    /**
     * @var string[]
     */
    public $inputs;
    protected $_name = [
        'functionVersion' => 'functionVersion',
        'inputs' => 'inputs',
    ];

    public function validate()
    {
        if (\is_array($this->inputs)) {
            Model::validateArray($this->inputs);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->functionVersion) {
            $res['functionVersion'] = $this->functionVersion;
        }

        if (null !== $this->inputs) {
            if (\is_array($this->inputs)) {
                $res['inputs'] = [];
                foreach ($this->inputs as $key1 => $value1) {
                    $res['inputs'][$key1] = $value1;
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
        if (isset($map['functionVersion'])) {
            $model->functionVersion = $map['functionVersion'];
        }

        if (isset($map['inputs'])) {
            if (!empty($map['inputs'])) {
                $model->inputs = [];
                foreach ($map['inputs'] as $key1 => $value1) {
                    $model->inputs[$key1] = $value1;
                }
            }
        }

        return $model;
    }
}
