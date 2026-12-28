<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SfmMultiModalApp\V20250909\Models\DescribeMmAppResponseBody\modelConfig\functionCalling\function_;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\SfmMultiModalApp\V20250909\Models\ModelConfigFunctionCallingFunctionParametersPropertiesValue;

class parameters extends Model
{
    /**
     * @var ModelConfigFunctionCallingFunctionParametersPropertiesValue[]
     */
    public $properties;

    /**
     * @var string[]
     */
    public $required;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'properties' => 'Properties',
        'required' => 'Required',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (\is_array($this->properties)) {
            Model::validateArray($this->properties);
        }
        if (\is_array($this->required)) {
            Model::validateArray($this->required);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->properties) {
            if (\is_array($this->properties)) {
                $res['Properties'] = [];
                foreach ($this->properties as $key1 => $value1) {
                    $res['Properties'][$key1] = null !== $value1 ? $value1->toArray($noStream) : $value1;
                }
            }
        }

        if (null !== $this->required) {
            if (\is_array($this->required)) {
                $res['Required'] = [];
                $n1 = 0;
                foreach ($this->required as $item1) {
                    $res['Required'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['Properties'])) {
            if (!empty($map['Properties'])) {
                $model->properties = [];
                foreach ($map['Properties'] as $key1 => $value1) {
                    $model->properties[$key1] = ModelConfigFunctionCallingFunctionParametersPropertiesValue::fromMap($value1);
                }
            }
        }

        if (isset($map['Required'])) {
            if (!empty($map['Required'])) {
                $model->required = [];
                $n1 = 0;
                foreach ($map['Required'] as $item1) {
                    $model->required[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
