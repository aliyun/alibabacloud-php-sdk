<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetSessionScanTaskResponseBody\analysis;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetSessionScanTaskResponseBody\fixedWindow;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetSessionScanTaskResponseBody\schedule;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetSessionScanTaskResponseBody\scope;

class GetSessionScanTaskResponseBody extends Model
{
    /**
     * @var string[]
     */
    public $agents;

    /**
     * @var bool
     */
    public $allPositions;

    /**
     * @var analysis
     */
    public $analysis;

    /**
     * @var string
     */
    public $analysisType;

    /**
     * @var string
     */
    public $blockedReason;

    /**
     * @var bool
     */
    public $canEdit;

    /**
     * @var bool
     */
    public $canRun;

    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $definitionId;

    /**
     * @var string
     */
    public $executionMode;

    /**
     * @var fixedWindow
     */
    public $fixedWindow;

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
    public $message;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $nextRunAt;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var bool
     */
    public $requiresScopeConfirmation;

    /**
     * @var string
     */
    public $scenario;

    /**
     * @var schedule
     */
    public $schedule;

    /**
     * @var bool
     */
    public $scheduleEnabled;

    /**
     * @var scope
     */
    public $scope;

    /**
     * @var string
     */
    public $scopeSemantics;

    /**
     * @var string
     */
    public $updatedAt;

    /**
     * @var int
     */
    public $version;
    protected $_name = [
        'agents' => 'agents',
        'allPositions' => 'allPositions',
        'analysis' => 'analysis',
        'analysisType' => 'analysisType',
        'blockedReason' => 'blockedReason',
        'canEdit' => 'canEdit',
        'canRun' => 'canRun',
        'code' => 'code',
        'definitionId' => 'definitionId',
        'executionMode' => 'executionMode',
        'fixedWindow' => 'fixedWindow',
        'graphName' => 'graphName',
        'includeCollaboration' => 'includeCollaboration',
        'maxRetryCount' => 'maxRetryCount',
        'message' => 'message',
        'name' => 'name',
        'nextRunAt' => 'nextRunAt',
        'requestId' => 'requestId',
        'requiresScopeConfirmation' => 'requiresScopeConfirmation',
        'scenario' => 'scenario',
        'schedule' => 'schedule',
        'scheduleEnabled' => 'scheduleEnabled',
        'scope' => 'scope',
        'scopeSemantics' => 'scopeSemantics',
        'updatedAt' => 'updatedAt',
        'version' => 'version',
    ];

    public function validate()
    {
        if (\is_array($this->agents)) {
            Model::validateArray($this->agents);
        }
        if (null !== $this->analysis) {
            $this->analysis->validate();
        }
        if (null !== $this->fixedWindow) {
            $this->fixedWindow->validate();
        }
        if (null !== $this->schedule) {
            $this->schedule->validate();
        }
        if (null !== $this->scope) {
            $this->scope->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agents) {
            if (\is_array($this->agents)) {
                $res['agents'] = [];
                $n1 = 0;
                foreach ($this->agents as $item1) {
                    $res['agents'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->allPositions) {
            $res['allPositions'] = $this->allPositions;
        }

        if (null !== $this->analysis) {
            $res['analysis'] = null !== $this->analysis ? $this->analysis->toArray($noStream) : $this->analysis;
        }

        if (null !== $this->analysisType) {
            $res['analysisType'] = $this->analysisType;
        }

        if (null !== $this->blockedReason) {
            $res['blockedReason'] = $this->blockedReason;
        }

        if (null !== $this->canEdit) {
            $res['canEdit'] = $this->canEdit;
        }

        if (null !== $this->canRun) {
            $res['canRun'] = $this->canRun;
        }

        if (null !== $this->code) {
            $res['code'] = $this->code;
        }

        if (null !== $this->definitionId) {
            $res['definitionId'] = $this->definitionId;
        }

        if (null !== $this->executionMode) {
            $res['executionMode'] = $this->executionMode;
        }

        if (null !== $this->fixedWindow) {
            $res['fixedWindow'] = null !== $this->fixedWindow ? $this->fixedWindow->toArray($noStream) : $this->fixedWindow;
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

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->nextRunAt) {
            $res['nextRunAt'] = $this->nextRunAt;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->requiresScopeConfirmation) {
            $res['requiresScopeConfirmation'] = $this->requiresScopeConfirmation;
        }

        if (null !== $this->scenario) {
            $res['scenario'] = $this->scenario;
        }

        if (null !== $this->schedule) {
            $res['schedule'] = null !== $this->schedule ? $this->schedule->toArray($noStream) : $this->schedule;
        }

        if (null !== $this->scheduleEnabled) {
            $res['scheduleEnabled'] = $this->scheduleEnabled;
        }

        if (null !== $this->scope) {
            $res['scope'] = null !== $this->scope ? $this->scope->toArray($noStream) : $this->scope;
        }

        if (null !== $this->scopeSemantics) {
            $res['scopeSemantics'] = $this->scopeSemantics;
        }

        if (null !== $this->updatedAt) {
            $res['updatedAt'] = $this->updatedAt;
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
            if (!empty($map['agents'])) {
                $model->agents = [];
                $n1 = 0;
                foreach ($map['agents'] as $item1) {
                    $model->agents[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['allPositions'])) {
            $model->allPositions = $map['allPositions'];
        }

        if (isset($map['analysis'])) {
            $model->analysis = analysis::fromMap($map['analysis']);
        }

        if (isset($map['analysisType'])) {
            $model->analysisType = $map['analysisType'];
        }

        if (isset($map['blockedReason'])) {
            $model->blockedReason = $map['blockedReason'];
        }

        if (isset($map['canEdit'])) {
            $model->canEdit = $map['canEdit'];
        }

        if (isset($map['canRun'])) {
            $model->canRun = $map['canRun'];
        }

        if (isset($map['code'])) {
            $model->code = $map['code'];
        }

        if (isset($map['definitionId'])) {
            $model->definitionId = $map['definitionId'];
        }

        if (isset($map['executionMode'])) {
            $model->executionMode = $map['executionMode'];
        }

        if (isset($map['fixedWindow'])) {
            $model->fixedWindow = fixedWindow::fromMap($map['fixedWindow']);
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

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['nextRunAt'])) {
            $model->nextRunAt = $map['nextRunAt'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['requiresScopeConfirmation'])) {
            $model->requiresScopeConfirmation = $map['requiresScopeConfirmation'];
        }

        if (isset($map['scenario'])) {
            $model->scenario = $map['scenario'];
        }

        if (isset($map['schedule'])) {
            $model->schedule = schedule::fromMap($map['schedule']);
        }

        if (isset($map['scheduleEnabled'])) {
            $model->scheduleEnabled = $map['scheduleEnabled'];
        }

        if (isset($map['scope'])) {
            $model->scope = scope::fromMap($map['scope']);
        }

        if (isset($map['scopeSemantics'])) {
            $model->scopeSemantics = $map['scopeSemantics'];
        }

        if (isset($map['updatedAt'])) {
            $model->updatedAt = $map['updatedAt'];
        }

        if (isset($map['version'])) {
            $model->version = $map['version'];
        }

        return $model;
    }
}
