<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody\data\factTableDTO\pkAttribute;

use AlibabaCloud\Dara\Model;

class dimRelationDTOList extends Model
{
    /**
     * @var string
     */
    public $attributeDefaultValue;

    /**
     * @var int
     */
    public $attributeId;

    /**
     * @var int
     */
    public $dimId;

    /**
     * @var bool
     */
    public $haveDenepency;

    /**
     * @var int
     */
    public $refBizObjectId;

    /**
     * @var int
     */
    public $refDimId;

    /**
     * @var string
     */
    public $refDimRole;

    /**
     * @var string
     */
    public $refDimRoleCn;

    /**
     * @var string
     */
    public $refDimensionPartitionMappingType;

    /**
     * @var int
     */
    public $relationType;

    /**
     * @var int
     */
    public $tenantId;
    protected $_name = [
        'attributeDefaultValue' => 'AttributeDefaultValue',
        'attributeId' => 'AttributeId',
        'dimId' => 'DimId',
        'haveDenepency' => 'HaveDenepency',
        'refBizObjectId' => 'RefBizObjectId',
        'refDimId' => 'RefDimId',
        'refDimRole' => 'RefDimRole',
        'refDimRoleCn' => 'RefDimRoleCn',
        'refDimensionPartitionMappingType' => 'RefDimensionPartitionMappingType',
        'relationType' => 'RelationType',
        'tenantId' => 'TenantId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->attributeDefaultValue) {
            $res['AttributeDefaultValue'] = $this->attributeDefaultValue;
        }

        if (null !== $this->attributeId) {
            $res['AttributeId'] = $this->attributeId;
        }

        if (null !== $this->dimId) {
            $res['DimId'] = $this->dimId;
        }

        if (null !== $this->haveDenepency) {
            $res['HaveDenepency'] = $this->haveDenepency;
        }

        if (null !== $this->refBizObjectId) {
            $res['RefBizObjectId'] = $this->refBizObjectId;
        }

        if (null !== $this->refDimId) {
            $res['RefDimId'] = $this->refDimId;
        }

        if (null !== $this->refDimRole) {
            $res['RefDimRole'] = $this->refDimRole;
        }

        if (null !== $this->refDimRoleCn) {
            $res['RefDimRoleCn'] = $this->refDimRoleCn;
        }

        if (null !== $this->refDimensionPartitionMappingType) {
            $res['RefDimensionPartitionMappingType'] = $this->refDimensionPartitionMappingType;
        }

        if (null !== $this->relationType) {
            $res['RelationType'] = $this->relationType;
        }

        if (null !== $this->tenantId) {
            $res['TenantId'] = $this->tenantId;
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
        if (isset($map['AttributeDefaultValue'])) {
            $model->attributeDefaultValue = $map['AttributeDefaultValue'];
        }

        if (isset($map['AttributeId'])) {
            $model->attributeId = $map['AttributeId'];
        }

        if (isset($map['DimId'])) {
            $model->dimId = $map['DimId'];
        }

        if (isset($map['HaveDenepency'])) {
            $model->haveDenepency = $map['HaveDenepency'];
        }

        if (isset($map['RefBizObjectId'])) {
            $model->refBizObjectId = $map['RefBizObjectId'];
        }

        if (isset($map['RefDimId'])) {
            $model->refDimId = $map['RefDimId'];
        }

        if (isset($map['RefDimRole'])) {
            $model->refDimRole = $map['RefDimRole'];
        }

        if (isset($map['RefDimRoleCn'])) {
            $model->refDimRoleCn = $map['RefDimRoleCn'];
        }

        if (isset($map['RefDimensionPartitionMappingType'])) {
            $model->refDimensionPartitionMappingType = $map['RefDimensionPartitionMappingType'];
        }

        if (isset($map['RelationType'])) {
            $model->relationType = $map['RelationType'];
        }

        if (isset($map['TenantId'])) {
            $model->tenantId = $map['TenantId'];
        }

        return $model;
    }
}
