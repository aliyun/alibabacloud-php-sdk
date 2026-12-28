<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SfmMultiModalApp\V20250909\Models\ListMmAppResponseBody\appInfoList\modelConfig\functionCalling\function_;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\SfmMultiModalApp\V20250909\Models\AppInfoListModelConfigFunctionCallingFunctionParametersPropertiesValue;

class parameters extends Model
{
    /**
     * @var AppInfoListModelConfigFunctionCallingFunctionParametersPropertiesValue[]
     */
    public $properties;

    /**
     * @var string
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
            $res['Required'] = $this->required;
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
                    $model->properties[$key1] = AppInfoListModelConfigFunctionCallingFunctionParametersPropertiesValue::fromMap($value1);
                }
            }
        }

        if (isset($map['Required'])) {
            $model->required = $map['Required'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
