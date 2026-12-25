<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetDerivedIndexVersionResponseBody\data;

use AlibabaCloud\Dara\Model;

class pathList extends Model
{
    /**
     * @var int
     */
    public $atomIndexId;

    /**
     * @var string
     */
    public $bizObjectCn;

    /**
     * @var string
     */
    public $bizObjectName;

    /**
     * @var string
     */
    public $bizOwner;

    /**
     * @var string
     */
    public $cn;

    /**
     * @var string
     */
    public $dataOwner;

    /**
     * @var int
     */
    public $derivedIndexId;

    /**
     * @var string
     */
    public $des;

    /**
     * @var int
     */
    public $dimensionId;

    /**
     * @var string
     */
    public $gmtCreate;

    /**
     * @var string
     */
    public $gmtModified;

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $lastModifier;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $opsOwner;

    /**
     * @var string
     */
    public $owner;

    /**
     * @var string
     */
    public $roleCn;

    /**
     * @var string
     */
    public $roleName;

    /**
     * @var int
     */
    public $status;

    /**
     * @var int
     */
    public $tenantId;
    protected $_name = [
        'atomIndexId' => 'AtomIndexId',
        'bizObjectCn' => 'BizObjectCn',
        'bizObjectName' => 'BizObjectName',
        'bizOwner' => 'BizOwner',
        'cn' => 'Cn',
        'dataOwner' => 'DataOwner',
        'derivedIndexId' => 'DerivedIndexId',
        'des' => 'Des',
        'dimensionId' => 'DimensionId',
        'gmtCreate' => 'GmtCreate',
        'gmtModified' => 'GmtModified',
        'id' => 'Id',
        'lastModifier' => 'LastModifier',
        'name' => 'Name',
        'opsOwner' => 'OpsOwner',
        'owner' => 'Owner',
        'roleCn' => 'RoleCn',
        'roleName' => 'RoleName',
        'status' => 'Status',
        'tenantId' => 'TenantId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->atomIndexId) {
            $res['AtomIndexId'] = $this->atomIndexId;
        }

        if (null !== $this->bizObjectCn) {
            $res['BizObjectCn'] = $this->bizObjectCn;
        }

        if (null !== $this->bizObjectName) {
            $res['BizObjectName'] = $this->bizObjectName;
        }

        if (null !== $this->bizOwner) {
            $res['BizOwner'] = $this->bizOwner;
        }

        if (null !== $this->cn) {
            $res['Cn'] = $this->cn;
        }

        if (null !== $this->dataOwner) {
            $res['DataOwner'] = $this->dataOwner;
        }

        if (null !== $this->derivedIndexId) {
            $res['DerivedIndexId'] = $this->derivedIndexId;
        }

        if (null !== $this->des) {
            $res['Des'] = $this->des;
        }

        if (null !== $this->dimensionId) {
            $res['DimensionId'] = $this->dimensionId;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['GmtModified'] = $this->gmtModified;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->lastModifier) {
            $res['LastModifier'] = $this->lastModifier;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->opsOwner) {
            $res['OpsOwner'] = $this->opsOwner;
        }

        if (null !== $this->owner) {
            $res['Owner'] = $this->owner;
        }

        if (null !== $this->roleCn) {
            $res['RoleCn'] = $this->roleCn;
        }

        if (null !== $this->roleName) {
            $res['RoleName'] = $this->roleName;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['AtomIndexId'])) {
            $model->atomIndexId = $map['AtomIndexId'];
        }

        if (isset($map['BizObjectCn'])) {
            $model->bizObjectCn = $map['BizObjectCn'];
        }

        if (isset($map['BizObjectName'])) {
            $model->bizObjectName = $map['BizObjectName'];
        }

        if (isset($map['BizOwner'])) {
            $model->bizOwner = $map['BizOwner'];
        }

        if (isset($map['Cn'])) {
            $model->cn = $map['Cn'];
        }

        if (isset($map['DataOwner'])) {
            $model->dataOwner = $map['DataOwner'];
        }

        if (isset($map['DerivedIndexId'])) {
            $model->derivedIndexId = $map['DerivedIndexId'];
        }

        if (isset($map['Des'])) {
            $model->des = $map['Des'];
        }

        if (isset($map['DimensionId'])) {
            $model->dimensionId = $map['DimensionId'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['GmtModified'])) {
            $model->gmtModified = $map['GmtModified'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['LastModifier'])) {
            $model->lastModifier = $map['LastModifier'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['OpsOwner'])) {
            $model->opsOwner = $map['OpsOwner'];
        }

        if (isset($map['Owner'])) {
            $model->owner = $map['Owner'];
        }

        if (isset($map['RoleCn'])) {
            $model->roleCn = $map['RoleCn'];
        }

        if (isset($map['RoleName'])) {
            $model->roleName = $map['RoleName'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TenantId'])) {
            $model->tenantId = $map['TenantId'];
        }

        return $model;
    }
}
