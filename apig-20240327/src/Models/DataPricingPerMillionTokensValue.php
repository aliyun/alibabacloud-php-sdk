<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models;

use AlibabaCloud\Dara\Model;

class DataPricingPerMillionTokensValue extends Model
{
    /**
     * @var float
     */
    public $input;

    /**
     * @var float
     */
    public $output;

    /**
     * @var float
     */
    public $cachedInput;
    protected $_name = [
        'input' => 'input',
        'output' => 'output',
        'cachedInput' => 'cachedInput',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->input) {
            $res['input'] = $this->input;
        }

        if (null !== $this->output) {
            $res['output'] = $this->output;
        }

        if (null !== $this->cachedInput) {
            $res['cachedInput'] = $this->cachedInput;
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
        if (isset($map['input'])) {
            $model->input = $map['input'];
        }

        if (isset($map['output'])) {
            $model->output = $map['output'];
        }

        if (isset($map['cachedInput'])) {
            $model->cachedInput = $map['cachedInput'];
        }

        return $model;
    }
}
