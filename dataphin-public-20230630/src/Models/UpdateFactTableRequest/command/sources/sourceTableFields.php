<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateFactTableRequest\command\sources;

use AlibabaCloud\Dara\Model;

class sourceTableFields extends Model
{
    /**
     * @var string
     */
    public $dataType;

    /**
     * @var string
     */
    public $fieldName;

    /**
     * @var bool
     */
    public $isPartition;
    protected $_name = [
        'dataType' => 'DataType',
        'fieldName' => 'FieldName',
        'isPartition' => 'IsPartition',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataType) {
            $res['DataType'] = $this->dataType;
        }

        if (null !== $this->fieldName) {
            $res['FieldName'] = $this->fieldName;
        }

        if (null !== $this->isPartition) {
            $res['IsPartition'] = $this->isPartition;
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
        if (isset($map['DataType'])) {
            $model->dataType = $map['DataType'];
        }

        if (isset($map['FieldName'])) {
            $model->fieldName = $map['FieldName'];
        }

        if (isset($map['IsPartition'])) {
            $model->isPartition = $map['IsPartition'];
        }

        return $model;
    }
}
