<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateFactTableRequest\command\attributes;

use AlibabaCloud\Dara\Model;

class dependencies extends Model
{
    /**
     * @var string
     */
    public $aliasName;

    /**
     * @var string[]
     */
    public $fieldNames;
    protected $_name = [
        'aliasName' => 'AliasName',
        'fieldNames' => 'FieldNames',
    ];

    public function validate()
    {
        if (\is_array($this->fieldNames)) {
            Model::validateArray($this->fieldNames);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aliasName) {
            $res['AliasName'] = $this->aliasName;
        }

        if (null !== $this->fieldNames) {
            if (\is_array($this->fieldNames)) {
                $res['FieldNames'] = [];
                $n1 = 0;
                foreach ($this->fieldNames as $item1) {
                    $res['FieldNames'][$n1] = $item1;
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
        if (isset($map['AliasName'])) {
            $model->aliasName = $map['AliasName'];
        }

        if (isset($map['FieldNames'])) {
            if (!empty($map['FieldNames'])) {
                $model->fieldNames = [];
                $n1 = 0;
                foreach ($map['FieldNames'] as $item1) {
                    $model->fieldNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
