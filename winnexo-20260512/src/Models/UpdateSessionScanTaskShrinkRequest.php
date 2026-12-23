<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;

class UpdateSessionScanTaskShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $agentsShrink;

    /**
     * @var bool
     */
    public $allPositions;

    /**
     * @var string
     */
    public $analysisShrink;

    /**
     * @var string
     */
    public $analysisType;

    /**
     * @var string
     */
    public $appToken;

    /**
     * @var bool
     */
    public $confirmScopeChange;

    /**
     * @var string
     */
    public $definitionId;

    /**
     * @var string
     */
    public $executionMode;

    /**
     * @var string
     */
    public $fixedWindowShrink;

    /**
     * @var string
     */
    public $graphName;

    /**
     * @var bool
     */
    public $includeCollaboration;

    /**
     * @var int
     */
    public $maxRetryCount;

    /**
     * @var string
     */
    public $name;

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
    public $scopeShrink;

    /**
     * @var string
     */
    public $tenantId;

    /**
     * @var int
     */
    public $version;
    protected $_name = [
        'agentsShrink' => 'agents',
        'allPositions' => 'allPositions',
        'analysisShrink' => 'analysis',
        'analysisType' => 'analysisType',
        'appToken' => 'appToken',
        'confirmScopeChange' => 'confirmScopeChange',
        'definitionId' => 'definitionId',
        'executionMode' => 'executionMode',
        'fixedWindowShrink' => 'fixedWindow',
        'graphName' => 'graphName',
        'includeCollaboration' => 'includeCollaboration',
        'maxRetryCount' => 'maxRetryCount',
        'name' => 'name',
        'opsUserCode' => 'opsUserCode',
        'opsUserId' => 'opsUserId',
        'scopeShrink' => 'scope',
        'tenantId' => 'tenantId',
        'version' => 'version',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentsShrink) {
            $res['agents'] = $this->agentsShrink;
        }

        if (null !== $this->allPositions) {
            $res['allPositions'] = $this->allPositions;
        }

        if (null !== $this->analysisShrink) {
            $res['analysis'] = $this->analysisShrink;
        }

        if (null !== $this->analysisType) {
            $res['analysisType'] = $this->analysisType;
        }

        if (null !== $this->appToken) {
            $res['appToken'] = $this->appToken;
        }

        if (null !== $this->confirmScopeChange) {
            $res['confirmScopeChange'] = $this->confirmScopeChange;
        }

        if (null !== $this->definitionId) {
            $res['definitionId'] = $this->definitionId;
        }

        if (null !== $this->executionMode) {
            $res['executionMode'] = $this->executionMode;
        }

        if (null !== $this->fixedWindowShrink) {
            $res['fixedWindow'] = $this->fixedWindowShrink;
        }

        if (null !== $this->graphName) {
            $res['graphName'] = $this->graphName;
        }

        if (null !== $this->includeCollaboration) {
            $res['includeCollaboration'] = $this->includeCollaboration;
        }

        if (null !== $this->maxRetryCount) {
            $res['maxRetryCount'] = $this->maxRetryCount;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->opsUserCode) {
            $res['opsUserCode'] = $this->opsUserCode;
        }

        if (null !== $this->opsUserId) {
            $res['opsUserId'] = $this->opsUserId;
        }

        if (null !== $this->scopeShrink) {
            $res['scope'] = $this->scopeShrink;
        }

        if (null !== $this->tenantId) {
            $res['tenantId'] = $this->tenantId;
        }

        if (null !== $this->version) {
            $res['version'] = $this->version;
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
        if (isset($map['agents'])) {
            $model->agentsShrink = $map['agents'];
        }

        if (isset($map['allPositions'])) {
            $model->allPositions = $map['allPositions'];
        }

        if (isset($map['analysis'])) {
            $model->analysisShrink = $map['analysis'];
        }

        if (isset($map['analysisType'])) {
            $model->analysisType = $map['analysisType'];
        }

        if (isset($map['appToken'])) {
            $model->appToken = $map['appToken'];
        }

        if (isset($map['confirmScopeChange'])) {
            $model->confirmScopeChange = $map['confirmScopeChange'];
        }

        if (isset($map['definitionId'])) {
            $model->definitionId = $map['definitionId'];
        }

        if (isset($map['executionMode'])) {
            $model->executionMode = $map['executionMode'];
        }

        if (isset($map['fixedWindow'])) {
            $model->fixedWindowShrink = $map['fixedWindow'];
        }

        if (isset($map['graphName'])) {
            $model->graphName = $map['graphName'];
        }

        if (isset($map['includeCollaboration'])) {
            $model->includeCollaboration = $map['includeCollaboration'];
        }

        if (isset($map['maxRetryCount'])) {
            $model->maxRetryCount = $map['maxRetryCount'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['opsUserCode'])) {
            $model->opsUserCode = $map['opsUserCode'];
        }

        if (isset($map['opsUserId'])) {
            $model->opsUserId = $map['opsUserId'];
        }

        if (isset($map['scope'])) {
            $model->scopeShrink = $map['scope'];
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        if (isset($map['version'])) {
            $model->version = $map['version'];
        }

        return $model;
    }
}
