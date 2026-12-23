<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetSummaryTableResponseBody\data;

use AlibabaCloud\Dara\Model;

class primaryKeys extends Model
{
    /**
     * @var int
     */
    public $attributeId;

    /**
     * @var string
     */
    public $dataType;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $name;

    /**
     * @var int
     */
    public $refDimensionId;

    /**
     * @var string
     */
    public $refDimensionRole;

    /**
     * @var string
     */
    public $refDimensionRoleDisplayName;

    /**
     * @var int
     */
    public $sequence;

    /**
     * @var int
     */
    public $timePartitionType;
    protected $_name = [
        'attributeId' => 'AttributeId',
        'dataType' => 'DataType',
        'displayName' => 'DisplayName',
        'name' => 'Name',
        'refDimensionId' => 'RefDimensionId',
        'refDimensionRole' => 'RefDimensionRole',
        'refDimensionRoleDisplayName' => 'RefDimensionRoleDisplayName',
        'sequence' => 'Sequence',
        'timePartitionType' => 'TimePartitionType',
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

        if (null !== $this->dataType) {
            $res['DataType'] = $this->dataType;
        }

        if (null !== $this->displayName) {
            $res['DisplayName'] = $this->displayName;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->refDimensionId) {
            $res['RefDimensionId'] = $this->refDimensionId;
        }

        if (null !== $this->refDimensionRole) {
            $res['RefDimensionRole'] = $this->refDimensionRole;
        }

        if (null !== $this->refDimensionRoleDisplayName) {
            $res['RefDimensionRoleDisplayName'] = $this->refDimensionRoleDisplayName;
        }

        if (null !== $this->sequence) {
            $res['Sequence'] = $this->sequence;
        }

        if (null !== $this->timePartitionType) {
            $res['TimePartitionType'] = $this->timePartitionType;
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

        if (isset($map['DataType'])) {
            $model->dataType = $map['DataType'];
        }

        if (isset($map['DisplayName'])) {
            $model->displayName = $map['DisplayName'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['RefDimensionId'])) {
            $model->refDimensionId = $map['RefDimensionId'];
        }

        if (isset($map['RefDimensionRole'])) {
            $model->refDimensionRole = $map['RefDimensionRole'];
        }

        if (isset($map['RefDimensionRoleDisplayName'])) {
            $model->refDimensionRoleDisplayName = $map['RefDimensionRoleDisplayName'];
        }

        if (isset($map['Sequence'])) {
            $model->sequence = $map['Sequence'];
        }

        if (isset($map['TimePartitionType'])) {
            $model->timePartitionType = $map['TimePartitionType'];
        }

        return $model;
    }
}
