<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody\data\factTableDTO\bizProcessDTOS;

use AlibabaCloud\Dara\Model;

class precursorBizProcesses extends Model
{
    /**
     * @var string
     */
    public $approvalProcessId;

    /**
     * @var string
     */
    public $approvalStatus;

    /**
     * @var int
     */
    public $bizUnitId;

    /**
     * @var string
     */
    public $cn;

    /**
     * @var int
     */
    public $dataDomainId;

    /**
     * @var bool
     */
    public $deleting;

    /**
     * @var string
     */
    public $des;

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
    public $lastModifierName;

    /**
     * @var string
     */
    public $name;

    /**
     * @var bool
     */
    public $offlining;

    /**
     * @var string
     */
    public $onlineStatus;

    /**
     * @var string
     */
    public $owner;

    /**
     * @var string
     */
    public $ownerName;

    /**
     * @var bool
     */
    public $publishing;

    /**
     * @var int
     */
    public $status;

    /**
     * @var string
     */
    public $subdividedType;

    /**
     * @var bool
     */
    public $submitting;

    /**
     * @var int
     */
    public $tenantId;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'approvalProcessId' => 'ApprovalProcessId',
        'approvalStatus' => 'ApprovalStatus',
        'bizUnitId' => 'BizUnitId',
        'cn' => 'Cn',
        'dataDomainId' => 'DataDomainId',
        'deleting' => 'Deleting',
        'des' => 'Des',
        'gmtCreate' => 'GmtCreate',
        'gmtModified' => 'GmtModified',
        'id' => 'Id',
        'lastModifier' => 'LastModifier',
        'lastModifierName' => 'LastModifierName',
        'name' => 'Name',
        'offlining' => 'Offlining',
        'onlineStatus' => 'OnlineStatus',
        'owner' => 'Owner',
        'ownerName' => 'OwnerName',
        'publishing' => 'Publishing',
        'status' => 'Status',
        'subdividedType' => 'SubdividedType',
        'submitting' => 'Submitting',
        'tenantId' => 'TenantId',
        'type' => 'Type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->approvalProcessId) {
            $res['ApprovalProcessId'] = $this->approvalProcessId;
        }

        if (null !== $this->approvalStatus) {
            $res['ApprovalStatus'] = $this->approvalStatus;
        }

        if (null !== $this->bizUnitId) {
            $res['BizUnitId'] = $this->bizUnitId;
        }

        if (null !== $this->cn) {
            $res['Cn'] = $this->cn;
        }

        if (null !== $this->dataDomainId) {
            $res['DataDomainId'] = $this->dataDomainId;
        }

        if (null !== $this->deleting) {
            $res['Deleting'] = $this->deleting;
        }

        if (null !== $this->des) {
            $res['Des'] = $this->des;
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

        if (null !== $this->lastModifierName) {
            $res['LastModifierName'] = $this->lastModifierName;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->offlining) {
            $res['Offlining'] = $this->offlining;
        }

        if (null !== $this->onlineStatus) {
            $res['OnlineStatus'] = $this->onlineStatus;
        }

        if (null !== $this->owner) {
            $res['Owner'] = $this->owner;
        }

        if (null !== $this->ownerName) {
            $res['OwnerName'] = $this->ownerName;
        }

        if (null !== $this->publishing) {
            $res['Publishing'] = $this->publishing;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->subdividedType) {
            $res['SubdividedType'] = $this->subdividedType;
        }

        if (null !== $this->submitting) {
            $res['Submitting'] = $this->submitting;
        }

        if (null !== $this->tenantId) {
            $res['TenantId'] = $this->tenantId;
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
        if (isset($map['ApprovalProcessId'])) {
            $model->approvalProcessId = $map['ApprovalProcessId'];
        }

        if (isset($map['ApprovalStatus'])) {
            $model->approvalStatus = $map['ApprovalStatus'];
        }

        if (isset($map['BizUnitId'])) {
            $model->bizUnitId = $map['BizUnitId'];
        }

        if (isset($map['Cn'])) {
            $model->cn = $map['Cn'];
        }

        if (isset($map['DataDomainId'])) {
            $model->dataDomainId = $map['DataDomainId'];
        }

        if (isset($map['Deleting'])) {
            $model->deleting = $map['Deleting'];
        }

        if (isset($map['Des'])) {
            $model->des = $map['Des'];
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

        if (isset($map['LastModifierName'])) {
            $model->lastModifierName = $map['LastModifierName'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Offlining'])) {
            $model->offlining = $map['Offlining'];
        }

        if (isset($map['OnlineStatus'])) {
            $model->onlineStatus = $map['OnlineStatus'];
        }

        if (isset($map['Owner'])) {
            $model->owner = $map['Owner'];
        }

        if (isset($map['OwnerName'])) {
            $model->ownerName = $map['OwnerName'];
        }

        if (isset($map['Publishing'])) {
            $model->publishing = $map['Publishing'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['SubdividedType'])) {
            $model->subdividedType = $map['SubdividedType'];
        }

        if (isset($map['Submitting'])) {
            $model->submitting = $map['Submitting'];
        }

        if (isset($map['TenantId'])) {
            $model->tenantId = $map['TenantId'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
