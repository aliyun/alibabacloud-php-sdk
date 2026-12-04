<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models\ChatMessagesRequest;

use AlibabaCloud\Dara\Model;

class inputs extends Model
{
    /**
     * @var string
     */
    public $appFlowExecutionId;

    /**
     * @var string
     */
    public $customAgentId;

    /**
     * @var string
     */
    public $enableThinking;

    /**
     * @var string
     */
    public $flowId;

    /**
     * @var string
     */
    public $language;

    /**
     * @var string
     */
    public $modelId;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $resumeCallId;

    /**
     * @var string
     */
    public $scheduledTaskId;

    /**
     * @var string
     */
    public $thinkEffort;

    /**
     * @var string
     */
    public $timezone;

    /**
     * @var string
     */
    public $toolApprovalMode;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'appFlowExecutionId' => 'AppFlowExecutionId',
        'customAgentId' => 'CustomAgentId',
        'enableThinking' => 'EnableThinking',
        'flowId' => 'FlowId',
        'language' => 'Language',
        'modelId' => 'ModelId',
        'regionId' => 'RegionId',
        'resumeCallId' => 'ResumeCallId',
        'scheduledTaskId' => 'ScheduledTaskId',
        'thinkEffort' => 'ThinkEffort',
        'timezone' => 'Timezone',
        'toolApprovalMode' => 'ToolApprovalMode',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->appFlowExecutionId) {
            $res['AppFlowExecutionId'] = $this->appFlowExecutionId;
        }

        if (null !== $this->customAgentId) {
            $res['CustomAgentId'] = $this->customAgentId;
        }

        if (null !== $this->enableThinking) {
            $res['EnableThinking'] = $this->enableThinking;
        }

        if (null !== $this->flowId) {
            $res['FlowId'] = $this->flowId;
        }

        if (null !== $this->language) {
            $res['Language'] = $this->language;
        }

        if (null !== $this->modelId) {
            $res['ModelId'] = $this->modelId;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->resumeCallId) {
            $res['ResumeCallId'] = $this->resumeCallId;
        }

        if (null !== $this->scheduledTaskId) {
            $res['ScheduledTaskId'] = $this->scheduledTaskId;
        }

        if (null !== $this->thinkEffort) {
            $res['ThinkEffort'] = $this->thinkEffort;
        }

        if (null !== $this->timezone) {
            $res['Timezone'] = $this->timezone;
        }

        if (null !== $this->toolApprovalMode) {
            $res['ToolApprovalMode'] = $this->toolApprovalMode;
        }

        if (null !== $this->workspaceId) {
            $res['WorkspaceId'] = $this->workspaceId;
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
        if (isset($map['AppFlowExecutionId'])) {
            $model->appFlowExecutionId = $map['AppFlowExecutionId'];
        }

        if (isset($map['CustomAgentId'])) {
            $model->customAgentId = $map['CustomAgentId'];
        }

        if (isset($map['EnableThinking'])) {
            $model->enableThinking = $map['EnableThinking'];
        }

        if (isset($map['FlowId'])) {
            $model->flowId = $map['FlowId'];
        }

        if (isset($map['Language'])) {
            $model->language = $map['Language'];
        }

        if (isset($map['ModelId'])) {
            $model->modelId = $map['ModelId'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['ResumeCallId'])) {
            $model->resumeCallId = $map['ResumeCallId'];
        }

        if (isset($map['ScheduledTaskId'])) {
            $model->scheduledTaskId = $map['ScheduledTaskId'];
        }

        if (isset($map['ThinkEffort'])) {
            $model->thinkEffort = $map['ThinkEffort'];
        }

        if (isset($map['Timezone'])) {
            $model->timezone = $map['Timezone'];
        }

        if (isset($map['ToolApprovalMode'])) {
            $model->toolApprovalMode = $map['ToolApprovalMode'];
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
