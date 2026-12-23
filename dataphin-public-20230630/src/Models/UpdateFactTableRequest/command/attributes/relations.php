<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\UpdateFactTableRequest\command\attributes;

use AlibabaCloud\Dara\Model;

class relations extends Model
{
    /**
     * @var string
     */
    public $defaultValue;

    /**
     * @var string
     */
    public $partitionMappingType;

    /**
     * @var int
     */
    public $refDimId;

    /**
     * @var string
     */
    public $relationType;

    /**
     * @var string
     */
    public $role;

    /**
     * @var string
     */
    public $roleDisplayName;
    protected $_name = [
        'defaultValue' => 'DefaultValue',
        'partitionMappingType' => 'PartitionMappingType',
        'refDimId' => 'RefDimId',
        'relationType' => 'RelationType',
        'role' => 'Role',
        'roleDisplayName' => 'RoleDisplayName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->defaultValue) {
            $res['DefaultValue'] = $this->defaultValue;
        }

        if (null !== $this->partitionMappingType) {
            $res['PartitionMappingType'] = $this->partitionMappingType;
        }

        if (null !== $this->refDimId) {
            $res['RefDimId'] = $this->refDimId;
        }

        if (null !== $this->relationType) {
            $res['RelationType'] = $this->relationType;
        }

        if (null !== $this->role) {
            $res['Role'] = $this->role;
        }

        if (null !== $this->roleDisplayName) {
            $res['RoleDisplayName'] = $this->roleDisplayName;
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
        if (isset($map['DefaultValue'])) {
            $model->defaultValue = $map['DefaultValue'];
        }

        if (isset($map['PartitionMappingType'])) {
            $model->partitionMappingType = $map['PartitionMappingType'];
        }

        if (isset($map['RefDimId'])) {
            $model->refDimId = $map['RefDimId'];
        }

        if (isset($map['RelationType'])) {
            $model->relationType = $map['RelationType'];
        }

        if (isset($map['Role'])) {
            $model->role = $map['Role'];
        }

        if (isset($map['RoleDisplayName'])) {
            $model->roleDisplayName = $map['RoleDisplayName'];
        }

        return $model;
    }
}
