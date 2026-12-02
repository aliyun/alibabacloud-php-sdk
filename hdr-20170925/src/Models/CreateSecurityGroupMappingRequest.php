<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class CreateSecurityGroupMappingRequest extends Model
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
    public $primaryInfrastructureId;

    /**
     * @var string
     */
    public $primarySecurityGroupId;

    /**
     * @var string
     */
    public $secondaryInfrastructureId;

    /**
     * @var string
     */
    public $secondarySecurityGroupId;

    /**
     * @var string
     */
    public $sitePairId;

    /**
     * @var string
     */
    public $siteScopeType;

    /**
     * @var string
     */
    public $zoneMappingId;
    protected $_name = [
        'autoCreateSecurityGroup' => 'AutoCreateSecurityGroup',
        'autoSyncRule' => 'AutoSyncRule',
        'createSecurityGroupName' => 'CreateSecurityGroupName',
        'primaryInfrastructureId' => 'PrimaryInfrastructureId',
        'primarySecurityGroupId' => 'PrimarySecurityGroupId',
        'secondaryInfrastructureId' => 'SecondaryInfrastructureId',
        'secondarySecurityGroupId' => 'SecondarySecurityGroupId',
        'sitePairId' => 'SitePairId',
        'siteScopeType' => 'SiteScopeType',
        'zoneMappingId' => 'ZoneMappingId',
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

        if (null !== $this->primaryInfrastructureId) {
            $res['PrimaryInfrastructureId'] = $this->primaryInfrastructureId;
        }

        if (null !== $this->primarySecurityGroupId) {
            $res['PrimarySecurityGroupId'] = $this->primarySecurityGroupId;
        }

        if (null !== $this->secondaryInfrastructureId) {
            $res['SecondaryInfrastructureId'] = $this->secondaryInfrastructureId;
        }

        if (null !== $this->secondarySecurityGroupId) {
            $res['SecondarySecurityGroupId'] = $this->secondarySecurityGroupId;
        }

        if (null !== $this->sitePairId) {
            $res['SitePairId'] = $this->sitePairId;
        }

        if (null !== $this->siteScopeType) {
            $res['SiteScopeType'] = $this->siteScopeType;
        }

        if (null !== $this->zoneMappingId) {
            $res['ZoneMappingId'] = $this->zoneMappingId;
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

        if (isset($map['PrimaryInfrastructureId'])) {
            $model->primaryInfrastructureId = $map['PrimaryInfrastructureId'];
        }

        if (isset($map['PrimarySecurityGroupId'])) {
            $model->primarySecurityGroupId = $map['PrimarySecurityGroupId'];
        }

        if (isset($map['SecondaryInfrastructureId'])) {
            $model->secondaryInfrastructureId = $map['SecondaryInfrastructureId'];
        }

        if (isset($map['SecondarySecurityGroupId'])) {
            $model->secondarySecurityGroupId = $map['SecondarySecurityGroupId'];
        }

        if (isset($map['SitePairId'])) {
            $model->sitePairId = $map['SitePairId'];
        }

        if (isset($map['SiteScopeType'])) {
            $model->siteScopeType = $map['SiteScopeType'];
        }

        if (isset($map['ZoneMappingId'])) {
            $model->zoneMappingId = $map['ZoneMappingId'];
        }

        return $model;
    }
}
