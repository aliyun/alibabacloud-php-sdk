<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;

class SetCollaborationGroupBusinessScopeShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $appToken;

    /**
     * @var string
     */
    public $collaborationGroupId;

    /**
     * @var string
     */
    public $coreAttributeNamesShrink;

    /**
     * @var string
     */
    public $coreObjectIdsShrink;

    /**
     * @var string
     */
    public $coreObjectType;

    /**
     * @var string
     */
    public $directAnalysisViewsShrink;

    /**
     * @var string
     */
    public $directRelationsShrink;

    /**
     * @var int
     */
    public $expectedScopeVersion;

    /**
     * @var string
     */
    public $graphName;

    /**
     * @var string
     */
    public $indirectRelationsShrink;

    /**
     * @var string
     */
    public $opsUserCode;

    /**
     * @var string
     */
    public $opsUserId;

    /**
     * @var string
     */
    public $scopeMode;

    /**
     * @var string
     */
    public $tenantId;
    protected $_name = [
        'appToken' => 'appToken',
        'collaborationGroupId' => 'collaborationGroupId',
        'coreAttributeNamesShrink' => 'coreAttributeNames',
        'coreObjectIdsShrink' => 'coreObjectIds',
        'coreObjectType' => 'coreObjectType',
        'directAnalysisViewsShrink' => 'directAnalysisViews',
        'directRelationsShrink' => 'directRelations',
        'expectedScopeVersion' => 'expectedScopeVersion',
        'graphName' => 'graphName',
        'indirectRelationsShrink' => 'indirectRelations',
        'opsUserCode' => 'opsUserCode',
        'opsUserId' => 'opsUserId',
        'scopeMode' => 'scopeMode',
        'tenantId' => 'tenantId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appToken) {
            $res['appToken'] = $this->appToken;
        }

        if (null !== $this->collaborationGroupId) {
            $res['collaborationGroupId'] = $this->collaborationGroupId;
        }

        if (null !== $this->coreAttributeNamesShrink) {
            $res['coreAttributeNames'] = $this->coreAttributeNamesShrink;
        }

        if (null !== $this->coreObjectIdsShrink) {
            $res['coreObjectIds'] = $this->coreObjectIdsShrink;
        }

        if (null !== $this->coreObjectType) {
            $res['coreObjectType'] = $this->coreObjectType;
        }

        if (null !== $this->directAnalysisViewsShrink) {
            $res['directAnalysisViews'] = $this->directAnalysisViewsShrink;
        }

        if (null !== $this->directRelationsShrink) {
            $res['directRelations'] = $this->directRelationsShrink;
        }

        if (null !== $this->expectedScopeVersion) {
            $res['expectedScopeVersion'] = $this->expectedScopeVersion;
        }

        if (null !== $this->graphName) {
            $res['graphName'] = $this->graphName;
        }

        if (null !== $this->indirectRelationsShrink) {
            $res['indirectRelations'] = $this->indirectRelationsShrink;
        }

        if (null !== $this->opsUserCode) {
            $res['opsUserCode'] = $this->opsUserCode;
        }

        if (null !== $this->opsUserId) {
            $res['opsUserId'] = $this->opsUserId;
        }

        if (null !== $this->scopeMode) {
            $res['scopeMode'] = $this->scopeMode;
        }

        if (null !== $this->tenantId) {
            $res['tenantId'] = $this->tenantId;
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
        if (isset($map['appToken'])) {
            $model->appToken = $map['appToken'];
        }

        if (isset($map['collaborationGroupId'])) {
            $model->collaborationGroupId = $map['collaborationGroupId'];
        }

        if (isset($map['coreAttributeNames'])) {
            $model->coreAttributeNamesShrink = $map['coreAttributeNames'];
        }

        if (isset($map['coreObjectIds'])) {
            $model->coreObjectIdsShrink = $map['coreObjectIds'];
        }

        if (isset($map['coreObjectType'])) {
            $model->coreObjectType = $map['coreObjectType'];
        }

        if (isset($map['directAnalysisViews'])) {
            $model->directAnalysisViewsShrink = $map['directAnalysisViews'];
        }

        if (isset($map['directRelations'])) {
            $model->directRelationsShrink = $map['directRelations'];
        }

        if (isset($map['expectedScopeVersion'])) {
            $model->expectedScopeVersion = $map['expectedScopeVersion'];
        }

        if (isset($map['graphName'])) {
            $model->graphName = $map['graphName'];
        }

        if (isset($map['indirectRelations'])) {
            $model->indirectRelationsShrink = $map['indirectRelations'];
        }

        if (isset($map['opsUserCode'])) {
            $model->opsUserCode = $map['opsUserCode'];
        }

        if (isset($map['opsUserId'])) {
            $model->opsUserId = $map['opsUserId'];
        }

        if (isset($map['scopeMode'])) {
            $model->scopeMode = $map['scopeMode'];
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        return $model;
    }
}
