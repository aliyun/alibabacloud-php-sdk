<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;

class UpdateAgentShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $agentId;

    /**
     * @var string
     */
    public $appToken;

    /**
     * @var string
     */
    public $avatarUrl;

    /**
     * @var string
     */
    public $businessAnalysisShrink;

    /**
     * @var string
     */
    public $businessLogicsShrink;

    /**
     * @var bool
     */
    public $clearDepartment;

    /**
     * @var string
     */
    public $connectionCodesShrink;

    /**
     * @var string
     */
    public $departmentId;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $graphName;

    /**
     * @var string
     */
    public $jobDescription;

    /**
     * @var string
     */
    public $linkedDirectoriesShrink;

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
    public $primaryObjectType;

    /**
     * @var string
     */
    public $recommendedSkillsShrink;

    /**
     * @var string
     */
    public $relationObjectTypesShrink;

    /**
     * @var string
     */
    public $skillsShrink;

    /**
     * @var string
     */
    public $tenantId;
    protected $_name = [
        'agentId' => 'agentId',
        'appToken' => 'appToken',
        'avatarUrl' => 'avatarUrl',
        'businessAnalysisShrink' => 'businessAnalysis',
        'businessLogicsShrink' => 'businessLogics',
        'clearDepartment' => 'clearDepartment',
        'connectionCodesShrink' => 'connectionCodes',
        'departmentId' => 'departmentId',
        'description' => 'description',
        'displayName' => 'displayName',
        'graphName' => 'graphName',
        'jobDescription' => 'jobDescription',
        'linkedDirectoriesShrink' => 'linkedDirectories',
        'opsUserCode' => 'opsUserCode',
        'opsUserId' => 'opsUserId',
        'primaryObjectType' => 'primaryObjectType',
        'recommendedSkillsShrink' => 'recommendedSkills',
        'relationObjectTypesShrink' => 'relationObjectTypes',
        'skillsShrink' => 'skills',
        'tenantId' => 'tenantId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentId) {
            $res['agentId'] = $this->agentId;
        }

        if (null !== $this->appToken) {
            $res['appToken'] = $this->appToken;
        }

        if (null !== $this->avatarUrl) {
            $res['avatarUrl'] = $this->avatarUrl;
        }

        if (null !== $this->businessAnalysisShrink) {
            $res['businessAnalysis'] = $this->businessAnalysisShrink;
        }

        if (null !== $this->businessLogicsShrink) {
            $res['businessLogics'] = $this->businessLogicsShrink;
        }

        if (null !== $this->clearDepartment) {
            $res['clearDepartment'] = $this->clearDepartment;
        }

        if (null !== $this->connectionCodesShrink) {
            $res['connectionCodes'] = $this->connectionCodesShrink;
        }

        if (null !== $this->departmentId) {
            $res['departmentId'] = $this->departmentId;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->displayName) {
            $res['displayName'] = $this->displayName;
        }

        if (null !== $this->graphName) {
            $res['graphName'] = $this->graphName;
        }

        if (null !== $this->jobDescription) {
            $res['jobDescription'] = $this->jobDescription;
        }

        if (null !== $this->linkedDirectoriesShrink) {
            $res['linkedDirectories'] = $this->linkedDirectoriesShrink;
        }

        if (null !== $this->opsUserCode) {
            $res['opsUserCode'] = $this->opsUserCode;
        }

        if (null !== $this->opsUserId) {
            $res['opsUserId'] = $this->opsUserId;
        }

        if (null !== $this->primaryObjectType) {
            $res['primaryObjectType'] = $this->primaryObjectType;
        }

        if (null !== $this->recommendedSkillsShrink) {
            $res['recommendedSkills'] = $this->recommendedSkillsShrink;
        }

        if (null !== $this->relationObjectTypesShrink) {
            $res['relationObjectTypes'] = $this->relationObjectTypesShrink;
        }

        if (null !== $this->skillsShrink) {
            $res['skills'] = $this->skillsShrink;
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
        if (isset($map['agentId'])) {
            $model->agentId = $map['agentId'];
        }

        if (isset($map['appToken'])) {
            $model->appToken = $map['appToken'];
        }

        if (isset($map['avatarUrl'])) {
            $model->avatarUrl = $map['avatarUrl'];
        }

        if (isset($map['businessAnalysis'])) {
            $model->businessAnalysisShrink = $map['businessAnalysis'];
        }

        if (isset($map['businessLogics'])) {
            $model->businessLogicsShrink = $map['businessLogics'];
        }

        if (isset($map['clearDepartment'])) {
            $model->clearDepartment = $map['clearDepartment'];
        }

        if (isset($map['connectionCodes'])) {
            $model->connectionCodesShrink = $map['connectionCodes'];
        }

        if (isset($map['departmentId'])) {
            $model->departmentId = $map['departmentId'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['displayName'])) {
            $model->displayName = $map['displayName'];
        }

        if (isset($map['graphName'])) {
            $model->graphName = $map['graphName'];
        }

        if (isset($map['jobDescription'])) {
            $model->jobDescription = $map['jobDescription'];
        }

        if (isset($map['linkedDirectories'])) {
            $model->linkedDirectoriesShrink = $map['linkedDirectories'];
        }

        if (isset($map['opsUserCode'])) {
            $model->opsUserCode = $map['opsUserCode'];
        }

        if (isset($map['opsUserId'])) {
            $model->opsUserId = $map['opsUserId'];
        }

        if (isset($map['primaryObjectType'])) {
            $model->primaryObjectType = $map['primaryObjectType'];
        }

        if (isset($map['recommendedSkills'])) {
            $model->recommendedSkillsShrink = $map['recommendedSkills'];
        }

        if (isset($map['relationObjectTypes'])) {
            $model->relationObjectTypesShrink = $map['relationObjectTypes'];
        }

        if (isset($map['skills'])) {
            $model->skillsShrink = $map['skills'];
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        return $model;
    }
}
