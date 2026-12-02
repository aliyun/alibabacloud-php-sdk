<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class UpdateSecurityGroupMappingRequest extends Model
{
    /**
     * @var bool
     */
    public $autoCreateSecurityGroup;

    /**
     * @var bool
     */
    public $autoSyncRule;

    /**
     * @var string
     */
    public $createSecurityGroupName;

    /**
     * @var string
     */
    public $drInfrastructureId;

    /**
     * @var string
     */
    public $primarySecurityGroupId;

    /**
     * @var string
     */
    public $productInfrastructureId;

    /**
     * @var string
     */
    public $secondarySecurityGroupId;

    /**
     * @var string
     */
    public $securityGroupMappingId;

    /**
     * @var string
     */
    public $sitePairId;

    /**
     * @var string
     */
    public $siteScopeType;
    protected $_name = [
        'autoCreateSecurityGroup' => 'AutoCreateSecurityGroup',
        'autoSyncRule' => 'AutoSyncRule',
        'createSecurityGroupName' => 'CreateSecurityGroupName',
        'drInfrastructureId' => 'DrInfrastructureId',
        'primarySecurityGroupId' => 'PrimarySecurityGroupId',
        'productInfrastructureId' => 'ProductInfrastructureId',
        'secondarySecurityGroupId' => 'SecondarySecurityGroupId',
        'securityGroupMappingId' => 'SecurityGroupMappingId',
        'sitePairId' => 'SitePairId',
        'siteScopeType' => 'SiteScopeType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->autoCreateSecurityGroup) {
            $res['AutoCreateSecurityGroup'] = $this->autoCreateSecurityGroup;
        }

        if (null !== $this->autoSyncRule) {
            $res['AutoSyncRule'] = $this->autoSyncRule;
        }

        if (null !== $this->createSecurityGroupName) {
            $res['CreateSecurityGroupName'] = $this->createSecurityGroupName;
        }

        if (null !== $this->drInfrastructureId) {
            $res['DrInfrastructureId'] = $this->drInfrastructureId;
        }

        if (null !== $this->primarySecurityGroupId) {
            $res['PrimarySecurityGroupId'] = $this->primarySecurityGroupId;
        }

        if (null !== $this->productInfrastructureId) {
            $res['ProductInfrastructureId'] = $this->productInfrastructureId;
        }

        if (null !== $this->secondarySecurityGroupId) {
            $res['SecondarySecurityGroupId'] = $this->secondarySecurityGroupId;
        }

        if (null !== $this->securityGroupMappingId) {
            $res['SecurityGroupMappingId'] = $this->securityGroupMappingId;
        }

        if (null !== $this->sitePairId) {
            $res['SitePairId'] = $this->sitePairId;
        }

        if (null !== $this->siteScopeType) {
            $res['SiteScopeType'] = $this->siteScopeType;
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
        if (isset($map['AutoCreateSecurityGroup'])) {
            $model->autoCreateSecurityGroup = $map['AutoCreateSecurityGroup'];
        }

        if (isset($map['AutoSyncRule'])) {
            $model->autoSyncRule = $map['AutoSyncRule'];
        }

        if (isset($map['CreateSecurityGroupName'])) {
            $model->createSecurityGroupName = $map['CreateSecurityGroupName'];
        }

        if (isset($map['DrInfrastructureId'])) {
            $model->drInfrastructureId = $map['DrInfrastructureId'];
        }

        if (isset($map['PrimarySecurityGroupId'])) {
            $model->primarySecurityGroupId = $map['PrimarySecurityGroupId'];
        }

        if (isset($map['ProductInfrastructureId'])) {
            $model->productInfrastructureId = $map['ProductInfrastructureId'];
        }

        if (isset($map['SecondarySecurityGroupId'])) {
            $model->secondarySecurityGroupId = $map['SecondarySecurityGroupId'];
        }

        if (isset($map['SecurityGroupMappingId'])) {
            $model->securityGroupMappingId = $map['SecurityGroupMappingId'];
        }

        if (isset($map['SitePairId'])) {
            $model->sitePairId = $map['SitePairId'];
        }

        if (isset($map['SiteScopeType'])) {
            $model->siteScopeType = $map['SiteScopeType'];
        }

        return $model;
    }
}
