<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class ChatSseRequest extends Model
{
    /**
     * @var string
     */
    public $agentType;

    /**
     * @var string
     */
    public $analysisMode;

    /**
     * @var string
     */
    public $analysisRunId;

    /**
     * @var string
     */
    public $chatId;

    /**
     * @var string
     */
    public $commandId;

    /**
     * @var string
     */
    public $dashboardContext;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var string
     */
    public $projectSchemaModel;

    /**
     * @var string
     */
    public $prompt;

    /**
     * @var bool
     */
    public $reportOnCompletion;

    /**
     * @var string
     */
    public $schemaName;

    /**
     * @var string
     */
    public $semanticPackId;

    /**
     * @var string
     */
    public $source;

    /**
     * @var string
     */
    public $workflowRequest;
    protected $_name = [
        'agentType' => 'agentType',
        'analysisMode' => 'analysisMode',
        'analysisRunId' => 'analysisRunId',
        'chatId' => 'chatId',
        'commandId' => 'commandId',
        'dashboardContext' => 'dashboardContext',
        'projectName' => 'projectName',
        'projectSchemaModel' => 'projectSchemaModel',
        'prompt' => 'prompt',
        'reportOnCompletion' => 'reportOnCompletion',
        'schemaName' => 'schemaName',
        'semanticPackId' => 'semanticPackId',
        'source' => 'source',
        'workflowRequest' => 'workflowRequest',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentType) {
            $res['agentType'] = $this->agentType;
        }

        if (null !== $this->analysisMode) {
            $res['analysisMode'] = $this->analysisMode;
        }

        if (null !== $this->analysisRunId) {
            $res['analysisRunId'] = $this->analysisRunId;
        }

        if (null !== $this->chatId) {
            $res['chatId'] = $this->chatId;
        }

        if (null !== $this->commandId) {
            $res['commandId'] = $this->commandId;
        }

        if (null !== $this->dashboardContext) {
            $res['dashboardContext'] = $this->dashboardContext;
        }

        if (null !== $this->projectName) {
            $res['projectName'] = $this->projectName;
        }

        if (null !== $this->projectSchemaModel) {
            $res['projectSchemaModel'] = $this->projectSchemaModel;
        }

        if (null !== $this->prompt) {
            $res['prompt'] = $this->prompt;
        }

        if (null !== $this->reportOnCompletion) {
            $res['reportOnCompletion'] = $this->reportOnCompletion;
        }

        if (null !== $this->schemaName) {
            $res['schemaName'] = $this->schemaName;
        }

        if (null !== $this->semanticPackId) {
            $res['semanticPackId'] = $this->semanticPackId;
        }

        if (null !== $this->source) {
            $res['source'] = $this->source;
        }

        if (null !== $this->workflowRequest) {
            $res['workflowRequest'] = $this->workflowRequest;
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
        if (isset($map['agentType'])) {
            $model->agentType = $map['agentType'];
        }

        if (isset($map['analysisMode'])) {
            $model->analysisMode = $map['analysisMode'];
        }

        if (isset($map['analysisRunId'])) {
            $model->analysisRunId = $map['analysisRunId'];
        }

        if (isset($map['chatId'])) {
            $model->chatId = $map['chatId'];
        }

        if (isset($map['commandId'])) {
            $model->commandId = $map['commandId'];
        }

        if (isset($map['dashboardContext'])) {
            $model->dashboardContext = $map['dashboardContext'];
        }

        if (isset($map['projectName'])) {
            $model->projectName = $map['projectName'];
        }

        if (isset($map['projectSchemaModel'])) {
            $model->projectSchemaModel = $map['projectSchemaModel'];
        }

        if (isset($map['prompt'])) {
            $model->prompt = $map['prompt'];
        }

        if (isset($map['reportOnCompletion'])) {
            $model->reportOnCompletion = $map['reportOnCompletion'];
        }

        if (isset($map['schemaName'])) {
            $model->schemaName = $map['schemaName'];
        }

        if (isset($map['semanticPackId'])) {
            $model->semanticPackId = $map['semanticPackId'];
        }

        if (isset($map['source'])) {
            $model->source = $map['source'];
        }

        if (isset($map['workflowRequest'])) {
            $model->workflowRequest = $map['workflowRequest'];
        }

        return $model;
    }
}
