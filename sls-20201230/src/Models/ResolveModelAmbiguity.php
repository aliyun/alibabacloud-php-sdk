<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class ResolveModelAmbiguity extends Model
{
    /**
     * @var mixed[][]
     */
    public $options;

    /**
     * @var string
     */
    public $question;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'options' => 'options',
        'question' => 'question',
        'type' => 'type',
    ];

    public function validate()
    {
        if (\is_array($this->options)) {
            Model::validateArray($this->options);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->options) {
            if (\is_array($this->options)) {
                $res['options'] = [];
                $n1 = 0;
                foreach ($this->options as $item1) {
                    if (\is_array($item1)) {
                        $res['options'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['options'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (null !== $this->question) {
            $res['question'] = $this->question;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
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
        if (isset($map['options'])) {
            if (!empty($map['options'])) {
                $model->options = [];
                $n1 = 0;
                foreach ($map['options'] as $item1) {
                    if (!empty($item1)) {
                        $model->options[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->options[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (isset($map['question'])) {
            $model->question = $map['question'];
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        return $model;
    }
}
