<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models\ListDataPermissionGranularityRowsResponseBody;

use AlibabaCloud\Dara\Model;

class slots extends Model
{
    /**
     * @var bool
     */
    public $allowWildcard;

    /**
     * @var string
     */
    public $dataType;

    /**
     * @var string
     */
    public $key;

    /**
     * @var string
     */
    public $label;
    protected $_name = [
        'allowWildcard' => 'AllowWildcard',
        'dataType' => 'DataType',
        'key' => 'Key',
        'label' => 'Label',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowWildcard) {
            $res['AllowWildcard'] = $this->allowWildcard;
        }

        if (null !== $this->dataType) {
            $res['DataType'] = $this->dataType;
        }

        if (null !== $this->key) {
            $res['Key'] = $this->key;
        }

        if (null !== $this->label) {
            $res['Label'] = $this->label;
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
        if (isset($map['AllowWildcard'])) {
            $model->allowWildcard = $map['AllowWildcard'];
        }

        if (isset($map['DataType'])) {
            $model->dataType = $map['DataType'];
        }

        if (isset($map['Key'])) {
            $model->key = $map['Key'];
        }

        if (isset($map['Label'])) {
            $model->label = $map['Label'];
        }

        return $model;
    }
}
