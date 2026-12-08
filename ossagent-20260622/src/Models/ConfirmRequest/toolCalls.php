<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OssAgent\V20260622\Models\ConfirmRequest;

use AlibabaCloud\Dara\Model;

class toolCalls extends Model
{
    /**
     * @var string
     */
    public $id;

    /**
     * @var mixed[]
     */
    public $input;

    /**
     * @var string
     */
    public $inputType;

    /**
     * @var mixed[]
     */
    public $modifiedInput;

    /**
     * @var string
     */
    public $name;

    /**
     * @var bool
     */
    public $requiresConfirmation;

    /**
     * @var bool
     */
    public $requiresParamInput;
    protected $_name = [
        'id' => 'id',
        'input' => 'input',
        'inputType' => 'inputType',
        'modifiedInput' => 'modifiedInput',
        'name' => 'name',
        'requiresConfirmation' => 'requiresConfirmation',
        'requiresParamInput' => 'requiresParamInput',
    ];

    public function validate()
    {
        if (\is_array($this->input)) {
            Model::validateArray($this->input);
        }
        if (\is_array($this->modifiedInput)) {
            Model::validateArray($this->modifiedInput);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->input) {
            if (\is_array($this->input)) {
                $res['input'] = [];
                foreach ($this->input as $key1 => $value1) {
                    $res['input'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->inputType) {
            $res['inputType'] = $this->inputType;
        }

        if (null !== $this->modifiedInput) {
            if (\is_array($this->modifiedInput)) {
                $res['modifiedInput'] = [];
                foreach ($this->modifiedInput as $key1 => $value1) {
                    $res['modifiedInput'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->requiresConfirmation) {
            $res['requiresConfirmation'] = $this->requiresConfirmation;
        }

        if (null !== $this->requiresParamInput) {
            $res['requiresParamInput'] = $this->requiresParamInput;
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
        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['input'])) {
            if (!empty($map['input'])) {
                $model->input = [];
                foreach ($map['input'] as $key1 => $value1) {
                    $model->input[$key1] = $value1;
                }
            }
        }

        if (isset($map['inputType'])) {
            $model->inputType = $map['inputType'];
        }

        if (isset($map['modifiedInput'])) {
            if (!empty($map['modifiedInput'])) {
                $model->modifiedInput = [];
                foreach ($map['modifiedInput'] as $key1 => $value1) {
                    $model->modifiedInput[$key1] = $value1;
                }
            }
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['requiresConfirmation'])) {
            $model->requiresConfirmation = $map['requiresConfirmation'];
        }

        if (isset($map['requiresParamInput'])) {
            $model->requiresParamInput = $map['requiresParamInput'];
        }

        return $model;
    }
}
