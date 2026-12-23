<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;

class CreateSessionScanTaskShrinkRequest extends Model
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
    public $requestKey;

    /**
     * @var string
     */
    public $scheduleShrink;

    /**
     * @var string
     */
    public $scopeShrink;

    /**
     * @var bool
     */
    public $startImmediately;

    /**
     * @var string
     */
    public $tenantId;
    protected $_name = [
        'agentsShrink' => 'agents',
        'allPositions' => 'allPositions',
        'analysisShrink' => 'analysis',
        'analysisType' => 'analysisType',
        'appToken' => 'appToken',
        'executionMode' => 'executionMode',
        'fixedWindowShrink' => 'fixedWindow',
        'graphName' => 'graphName',
        'includeCollaboration' => 'includeCollaboration',
        'maxRetryCount' => 'maxRetryCount',
        'name' => 'name',
        'opsUserCode' => 'opsUserCode',
        'opsUserId' => 'opsUserId',
        'requestKey' => 'requestKey',
        'scheduleShrink' => 'schedule',
        'scopeShrink' => 'scope',
        'startImmediately' => 'startImmediately',
        'tenantId' => 'tenantId',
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

        if (null !== $this->requestKey) {
            $res['requestKey'] = $this->requestKey;
        }

        if (null !== $this->scheduleShrink) {
            $res['schedule'] = $this->scheduleShrink;
        }

        if (null !== $this->scopeShrink) {
            $res['scope'] = $this->scopeShrink;
        }

        if (null !== $this->startImmediately) {
            $res['startImmediately'] = $this->startImmediately;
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

        if (isset($map['requestKey'])) {
            $model->requestKey = $map['requestKey'];
        }

        if (isset($map['schedule'])) {
            $model->scheduleShrink = $map['schedule'];
        }

        if (isset($map['scope'])) {
            $model->scopeShrink = $map['scope'];
        }

        if (isset($map['startImmediately'])) {
            $model->startImmediately = $map['startImmediately'];
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        return $model;
    }
}
