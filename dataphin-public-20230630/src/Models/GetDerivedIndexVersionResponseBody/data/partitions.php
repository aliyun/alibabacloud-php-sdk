<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexVersionResponseBody\data;

use AlibabaCloud\Dara\Model;

class partitions extends Model
{
    /**
     * @var int
     */
    public $attributeId;

    /**
     * @var string
     */
    public $partitionCn;

    /**
     * @var string
     */
    public $partitionColumnDataType;

    /**
     * @var string
     */
    public $partitionColumnDesc;

    /**
     * @var string
     */
    public $partitionColumnName;

    /**
     * @var string
     */
    public $partitionDataType;

    /**
     * @var string
     */
    public $partitionFormat;

    /**
     * @var string
     */
    public $partitionName;

    /**
     * @var int
     */
    public $partitionType;

    /**
     * @var bool
     */
    public $physicalColumnExist;
    protected $_name = [
        'attributeId' => 'AttributeId',
        'partitionCn' => 'PartitionCn',
        'partitionColumnDataType' => 'PartitionColumnDataType',
        'partitionColumnDesc' => 'PartitionColumnDesc',
        'partitionColumnName' => 'PartitionColumnName',
        'partitionDataType' => 'PartitionDataType',
        'partitionFormat' => 'PartitionFormat',
        'partitionName' => 'PartitionName',
        'partitionType' => 'PartitionType',
        'physicalColumnExist' => 'PhysicalColumnExist',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attributeId) {
            $res['AttributeId'] = $this->attributeId;
        }

        if (null !== $this->partitionCn) {
            $res['PartitionCn'] = $this->partitionCn;
        }

        if (null !== $this->partitionColumnDataType) {
            $res['PartitionColumnDataType'] = $this->partitionColumnDataType;
        }

        if (null !== $this->partitionColumnDesc) {
            $res['PartitionColumnDesc'] = $this->partitionColumnDesc;
        }

        if (null !== $this->partitionColumnName) {
            $res['PartitionColumnName'] = $this->partitionColumnName;
        }

        if (null !== $this->partitionDataType) {
            $res['PartitionDataType'] = $this->partitionDataType;
        }

        if (null !== $this->partitionFormat) {
            $res['PartitionFormat'] = $this->partitionFormat;
        }

        if (null !== $this->partitionName) {
            $res['PartitionName'] = $this->partitionName;
        }

        if (null !== $this->partitionType) {
            $res['PartitionType'] = $this->partitionType;
        }

        if (null !== $this->physicalColumnExist) {
            $res['PhysicalColumnExist'] = $this->physicalColumnExist;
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
        if (isset($map['AttributeId'])) {
            $model->attributeId = $map['AttributeId'];
        }

        if (isset($map['PartitionCn'])) {
            $model->partitionCn = $map['PartitionCn'];
        }

        if (isset($map['PartitionColumnDataType'])) {
            $model->partitionColumnDataType = $map['PartitionColumnDataType'];
        }

        if (isset($map['PartitionColumnDesc'])) {
            $model->partitionColumnDesc = $map['PartitionColumnDesc'];
        }

        if (isset($map['PartitionColumnName'])) {
            $model->partitionColumnName = $map['PartitionColumnName'];
        }

        if (isset($map['PartitionDataType'])) {
            $model->partitionDataType = $map['PartitionDataType'];
        }

        if (isset($map['PartitionFormat'])) {
            $model->partitionFormat = $map['PartitionFormat'];
        }

        if (isset($map['PartitionName'])) {
            $model->partitionName = $map['PartitionName'];
        }

        if (isset($map['PartitionType'])) {
            $model->partitionType = $map['PartitionType'];
        }

        if (isset($map['PhysicalColumnExist'])) {
            $model->physicalColumnExist = $map['PhysicalColumnExist'];
        }

        return $model;
    }
}
