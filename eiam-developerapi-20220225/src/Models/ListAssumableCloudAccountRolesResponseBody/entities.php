<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Eiamdeveloperapi\V20220225\Models\ListAssumableCloudAccountRolesResponseBody;

use AlibabaCloud\Dara\Model;

class entities extends Model
{
    /**
     * @var string
     */
    public $cloudAccountDescription;

    /**
     * @var string
     */
    public $cloudAccountId;

    /**
     * @var string
     */
    public $cloudAccountName;

    /**
     * @var string
     */
    public $cloudAccountRoleDescription;

    /**
     * @var string
     */
    public $cloudAccountRoleExternalId;

    /**
     * @var string
     */
    public $cloudAccountRoleId;

    /**
     * @var string
     */
    public $cloudAccountRoleName;

    /**
     * @var string
     */
    public $cloudAccountVendorType;

    /**
     * @var string
     */
    public $cloudPermissionTemplateDescription;

    /**
     * @var string
     */
    public $cloudPermissionTemplateId;

    /**
     * @var string
     */
    public $cloudPermissionTemplateName;

    /**
     * @var bool
     */
    public $createdByPermissionTemplate;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'cloudAccountDescription' => 'cloudAccountDescription',
        'cloudAccountId' => 'cloudAccountId',
        'cloudAccountName' => 'cloudAccountName',
        'cloudAccountRoleDescription' => 'cloudAccountRoleDescription',
        'cloudAccountRoleExternalId' => 'cloudAccountRoleExternalId',
        'cloudAccountRoleId' => 'cloudAccountRoleId',
        'cloudAccountRoleName' => 'cloudAccountRoleName',
        'cloudAccountVendorType' => 'cloudAccountVendorType',
        'cloudPermissionTemplateDescription' => 'cloudPermissionTemplateDescription',
        'cloudPermissionTemplateId' => 'cloudPermissionTemplateId',
        'cloudPermissionTemplateName' => 'cloudPermissionTemplateName',
        'createdByPermissionTemplate' => 'createdByPermissionTemplate',
        'status' => 'status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cloudAccountDescription) {
            $res['cloudAccountDescription'] = $this->cloudAccountDescription;
        }

        if (null !== $this->cloudAccountId) {
            $res['cloudAccountId'] = $this->cloudAccountId;
        }

        if (null !== $this->cloudAccountName) {
            $res['cloudAccountName'] = $this->cloudAccountName;
        }

        if (null !== $this->cloudAccountRoleDescription) {
            $res['cloudAccountRoleDescription'] = $this->cloudAccountRoleDescription;
        }

        if (null !== $this->cloudAccountRoleExternalId) {
            $res['cloudAccountRoleExternalId'] = $this->cloudAccountRoleExternalId;
        }

        if (null !== $this->cloudAccountRoleId) {
            $res['cloudAccountRoleId'] = $this->cloudAccountRoleId;
        }

        if (null !== $this->cloudAccountRoleName) {
            $res['cloudAccountRoleName'] = $this->cloudAccountRoleName;
        }

        if (null !== $this->cloudAccountVendorType) {
            $res['cloudAccountVendorType'] = $this->cloudAccountVendorType;
        }

        if (null !== $this->cloudPermissionTemplateDescription) {
            $res['cloudPermissionTemplateDescription'] = $this->cloudPermissionTemplateDescription;
        }

        if (null !== $this->cloudPermissionTemplateId) {
            $res['cloudPermissionTemplateId'] = $this->cloudPermissionTemplateId;
        }

        if (null !== $this->cloudPermissionTemplateName) {
            $res['cloudPermissionTemplateName'] = $this->cloudPermissionTemplateName;
        }

        if (null !== $this->createdByPermissionTemplate) {
            $res['createdByPermissionTemplate'] = $this->createdByPermissionTemplate;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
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
        if (isset($map['cloudAccountDescription'])) {
            $model->cloudAccountDescription = $map['cloudAccountDescription'];
        }

        if (isset($map['cloudAccountId'])) {
            $model->cloudAccountId = $map['cloudAccountId'];
        }

        if (isset($map['cloudAccountName'])) {
            $model->cloudAccountName = $map['cloudAccountName'];
        }

        if (isset($map['cloudAccountRoleDescription'])) {
            $model->cloudAccountRoleDescription = $map['cloudAccountRoleDescription'];
        }

        if (isset($map['cloudAccountRoleExternalId'])) {
            $model->cloudAccountRoleExternalId = $map['cloudAccountRoleExternalId'];
        }

        if (isset($map['cloudAccountRoleId'])) {
            $model->cloudAccountRoleId = $map['cloudAccountRoleId'];
        }

        if (isset($map['cloudAccountRoleName'])) {
            $model->cloudAccountRoleName = $map['cloudAccountRoleName'];
        }

        if (isset($map['cloudAccountVendorType'])) {
            $model->cloudAccountVendorType = $map['cloudAccountVendorType'];
        }

        if (isset($map['cloudPermissionTemplateDescription'])) {
            $model->cloudPermissionTemplateDescription = $map['cloudPermissionTemplateDescription'];
        }

        if (isset($map['cloudPermissionTemplateId'])) {
            $model->cloudPermissionTemplateId = $map['cloudPermissionTemplateId'];
        }

        if (isset($map['cloudPermissionTemplateName'])) {
            $model->cloudPermissionTemplateName = $map['cloudPermissionTemplateName'];
        }

        if (isset($map['createdByPermissionTemplate'])) {
            $model->createdByPermissionTemplate = $map['createdByPermissionTemplate'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        return $model;
    }
}
