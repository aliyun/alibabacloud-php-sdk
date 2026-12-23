<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DAS\V20200116\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\DAS\V20200116\Models\GetYaoChiAgentResponseBody\functionCall;
use AlibabaCloud\SDK\DAS\V20200116\Models\GetYaoChiAgentResponseBody\subAgentCall;
use AlibabaCloud\SDK\DAS\V20200116\Models\GetYaoChiAgentResponseBody\uiFunctionCall;

class GetYaoChiAgentResponseBody extends Model
{
    /**
     * @var mixed
     */
    public $activityContent;

    /**
     * @var string
     */
    public $activityType;

    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $content;

    /**
     * @var mixed
     */
    public $delta;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $encryptedValue;

    /**
     * @var string
     */
    public $entityId;

    /**
     * @var mixed
     */
    public $event;

    /**
     * @var functionCall[]
     */
    public $functionCall;

    /**
     * @var mixed
     */
    public $input;

    /**
     * @var string
     */
    public $message;

    /**
     * @var string
     */
    public $messageId;

    /**
     * @var mixed
     */
    public $messages;

    /**
     * @var string
     */
    public $name;

    /**
     * @var mixed
     */
    public $outcome;

    /**
     * @var string
     */
    public $parentId;

    /**
     * @var string
     */
    public $parentMessageId;

    /**
     * @var string
     */
    public $parentRunId;

    /**
     * @var string
     */
    public $parentSubagentRunId;

    /**
     * @var string
     */
    public $parentToolCallId;

    /**
     * @var mixed
     */
    public $patch;

    /**
     * @var string
     */
    public $product;

    /**
     * @var string
     */
    public $queryId;

    /**
     * @var mixed
     */
    public $rawEvent;

    /**
     * @var string
     */
    public $reasoningContent;

    /**
     * @var bool
     */
    public $replace;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var mixed
     */
    public $result;

    /**
     * @var string
     */
    public $role;

    /**
     * @var string
     */
    public $runId;

    /**
     * @var int
     */
    public $sequence;

    /**
     * @var string
     */
    public $sessionId;

    /**
     * @var mixed
     */
    public $snapshot;

    /**
     * @var string
     */
    public $source;

    /**
     * @var string
     */
    public $stepName;

    /**
     * @var subAgentCall[]
     */
    public $subAgentCall;

    /**
     * @var string
     */
    public $subagentRunId;

    /**
     * @var string
     */
    public $subtype;

    /**
     * @var string
     */
    public $threadId;

    /**
     * @var int
     */
    public $timestamp;

    /**
     * @var string
     */
    public $title;

    /**
     * @var string
     */
    public $toolCallId;

    /**
     * @var string
     */
    public $toolCallName;

    /**
     * @var string
     */
    public $type;

    /**
     * @var uiFunctionCall[]
     */
    public $uiFunctionCall;

    /**
     * @var mixed
     */
    public $usage;

    /**
     * @var mixed
     */
    public $value;
    protected $_name = [
        'activityContent' => 'ActivityContent',
        'activityType' => 'ActivityType',
        'code' => 'Code',
        'content' => 'Content',
        'delta' => 'Delta',
        'description' => 'Description',
        'encryptedValue' => 'EncryptedValue',
        'entityId' => 'EntityId',
        'event' => 'Event',
        'functionCall' => 'FunctionCall',
        'input' => 'Input',
        'message' => 'Message',
        'messageId' => 'MessageId',
        'messages' => 'Messages',
        'name' => 'Name',
        'outcome' => 'Outcome',
        'parentId' => 'ParentId',
        'parentMessageId' => 'ParentMessageId',
        'parentRunId' => 'ParentRunId',
        'parentSubagentRunId' => 'ParentSubagentRunId',
        'parentToolCallId' => 'ParentToolCallId',
        'patch' => 'Patch',
        'product' => 'Product',
        'queryId' => 'QueryId',
        'rawEvent' => 'RawEvent',
        'reasoningContent' => 'ReasoningContent',
        'replace' => 'Replace',
        'requestId' => 'RequestId',
        'result' => 'Result',
        'role' => 'Role',
        'runId' => 'RunId',
        'sequence' => 'Sequence',
        'sessionId' => 'SessionId',
        'snapshot' => 'Snapshot',
        'source' => 'Source',
        'stepName' => 'StepName',
        'subAgentCall' => 'SubAgentCall',
        'subagentRunId' => 'SubagentRunId',
        'subtype' => 'Subtype',
        'threadId' => 'ThreadId',
        'timestamp' => 'Timestamp',
        'title' => 'Title',
        'toolCallId' => 'ToolCallId',
        'toolCallName' => 'ToolCallName',
        'type' => 'Type',
        'uiFunctionCall' => 'UiFunctionCall',
        'usage' => 'Usage',
        'value' => 'Value',
    ];

    public function validate()
    {
        if (\is_array($this->functionCall)) {
            Model::validateArray($this->functionCall);
        }
        if (\is_array($this->subAgentCall)) {
            Model::validateArray($this->subAgentCall);
        }
        if (\is_array($this->uiFunctionCall)) {
            Model::validateArray($this->uiFunctionCall);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->activityContent) {
            $res['ActivityContent'] = $this->activityContent;
        }

        if (null !== $this->activityType) {
            $res['ActivityType'] = $this->activityType;
        }

        if (null !== $this->code) {
            $res['Code'] = $this->code;
        }

        if (null !== $this->content) {
            $res['Content'] = $this->content;
        }

        if (null !== $this->delta) {
            $res['Delta'] = $this->delta;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->encryptedValue) {
            $res['EncryptedValue'] = $this->encryptedValue;
        }

        if (null !== $this->entityId) {
            $res['EntityId'] = $this->entityId;
        }

        if (null !== $this->event) {
            $res['Event'] = $this->event;
        }

        if (null !== $this->functionCall) {
            if (\is_array($this->functionCall)) {
                $res['FunctionCall'] = [];
                $n1 = 0;
                foreach ($this->functionCall as $item1) {
                    $res['FunctionCall'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->input) {
            $res['Input'] = $this->input;
        }

        if (null !== $this->message) {
            $res['Message'] = $this->message;
        }

        if (null !== $this->messageId) {
            $res['MessageId'] = $this->messageId;
        }

        if (null !== $this->messages) {
            $res['Messages'] = $this->messages;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->outcome) {
            $res['Outcome'] = $this->outcome;
        }

        if (null !== $this->parentId) {
            $res['ParentId'] = $this->parentId;
        }

        if (null !== $this->parentMessageId) {
            $res['ParentMessageId'] = $this->parentMessageId;
        }

        if (null !== $this->parentRunId) {
            $res['ParentRunId'] = $this->parentRunId;
        }

        if (null !== $this->parentSubagentRunId) {
            $res['ParentSubagentRunId'] = $this->parentSubagentRunId;
        }

        if (null !== $this->parentToolCallId) {
            $res['ParentToolCallId'] = $this->parentToolCallId;
        }

        if (null !== $this->patch) {
            $res['Patch'] = $this->patch;
        }

        if (null !== $this->product) {
            $res['Product'] = $this->product;
        }

        if (null !== $this->queryId) {
            $res['QueryId'] = $this->queryId;
        }

        if (null !== $this->rawEvent) {
            $res['RawEvent'] = $this->rawEvent;
        }

        if (null !== $this->reasoningContent) {
            $res['ReasoningContent'] = $this->reasoningContent;
        }

        if (null !== $this->replace) {
            $res['Replace'] = $this->replace;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->result) {
            $res['Result'] = $this->result;
        }

        if (null !== $this->role) {
            $res['Role'] = $this->role;
        }

        if (null !== $this->runId) {
            $res['RunId'] = $this->runId;
        }

        if (null !== $this->sequence) {
            $res['Sequence'] = $this->sequence;
        }

        if (null !== $this->sessionId) {
            $res['SessionId'] = $this->sessionId;
        }

        if (null !== $this->snapshot) {
            $res['Snapshot'] = $this->snapshot;
        }

        if (null !== $this->source) {
            $res['Source'] = $this->source;
        }

        if (null !== $this->stepName) {
            $res['StepName'] = $this->stepName;
        }

        if (null !== $this->subAgentCall) {
            if (\is_array($this->subAgentCall)) {
                $res['SubAgentCall'] = [];
                $n1 = 0;
                foreach ($this->subAgentCall as $item1) {
                    $res['SubAgentCall'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->subagentRunId) {
            $res['SubagentRunId'] = $this->subagentRunId;
        }

        if (null !== $this->subtype) {
            $res['Subtype'] = $this->subtype;
        }

        if (null !== $this->threadId) {
            $res['ThreadId'] = $this->threadId;
        }

        if (null !== $this->timestamp) {
            $res['Timestamp'] = $this->timestamp;
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
        }

        if (null !== $this->toolCallId) {
            $res['ToolCallId'] = $this->toolCallId;
        }

        if (null !== $this->toolCallName) {
            $res['ToolCallName'] = $this->toolCallName;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
        }

        if (null !== $this->uiFunctionCall) {
            if (\is_array($this->uiFunctionCall)) {
                $res['UiFunctionCall'] = [];
                $n1 = 0;
                foreach ($this->uiFunctionCall as $item1) {
                    $res['UiFunctionCall'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->usage) {
            $res['Usage'] = $this->usage;
        }

        if (null !== $this->value) {
            $res['Value'] = $this->value;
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
        if (isset($map['ActivityContent'])) {
            $model->activityContent = $map['ActivityContent'];
        }

        if (isset($map['ActivityType'])) {
            $model->activityType = $map['ActivityType'];
        }

        if (isset($map['Code'])) {
            $model->code = $map['Code'];
        }

        if (isset($map['Content'])) {
            $model->content = $map['Content'];
        }

        if (isset($map['Delta'])) {
            $model->delta = $map['Delta'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['EncryptedValue'])) {
            $model->encryptedValue = $map['EncryptedValue'];
        }

        if (isset($map['EntityId'])) {
            $model->entityId = $map['EntityId'];
        }

        if (isset($map['Event'])) {
            $model->event = $map['Event'];
        }

        if (isset($map['FunctionCall'])) {
            if (!empty($map['FunctionCall'])) {
                $model->functionCall = [];
                $n1 = 0;
                foreach ($map['FunctionCall'] as $item1) {
                    $model->functionCall[$n1] = functionCall::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Input'])) {
            $model->input = $map['Input'];
        }

        if (isset($map['Message'])) {
            $model->message = $map['Message'];
        }

        if (isset($map['MessageId'])) {
            $model->messageId = $map['MessageId'];
        }

        if (isset($map['Messages'])) {
            $model->messages = $map['Messages'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Outcome'])) {
            $model->outcome = $map['Outcome'];
        }

        if (isset($map['ParentId'])) {
            $model->parentId = $map['ParentId'];
        }

        if (isset($map['ParentMessageId'])) {
            $model->parentMessageId = $map['ParentMessageId'];
        }

        if (isset($map['ParentRunId'])) {
            $model->parentRunId = $map['ParentRunId'];
        }

        if (isset($map['ParentSubagentRunId'])) {
            $model->parentSubagentRunId = $map['ParentSubagentRunId'];
        }

        if (isset($map['ParentToolCallId'])) {
            $model->parentToolCallId = $map['ParentToolCallId'];
        }

        if (isset($map['Patch'])) {
            $model->patch = $map['Patch'];
        }

        if (isset($map['Product'])) {
            $model->product = $map['Product'];
        }

        if (isset($map['QueryId'])) {
            $model->queryId = $map['QueryId'];
        }

        if (isset($map['RawEvent'])) {
            $model->rawEvent = $map['RawEvent'];
        }

        if (isset($map['ReasoningContent'])) {
            $model->reasoningContent = $map['ReasoningContent'];
        }

        if (isset($map['Replace'])) {
            $model->replace = $map['Replace'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Result'])) {
            $model->result = $map['Result'];
        }

        if (isset($map['Role'])) {
            $model->role = $map['Role'];
        }

        if (isset($map['RunId'])) {
            $model->runId = $map['RunId'];
        }

        if (isset($map['Sequence'])) {
            $model->sequence = $map['Sequence'];
        }

        if (isset($map['SessionId'])) {
            $model->sessionId = $map['SessionId'];
        }

        if (isset($map['Snapshot'])) {
            $model->snapshot = $map['Snapshot'];
        }

        if (isset($map['Source'])) {
            $model->source = $map['Source'];
        }

        if (isset($map['StepName'])) {
            $model->stepName = $map['StepName'];
        }

        if (isset($map['SubAgentCall'])) {
            if (!empty($map['SubAgentCall'])) {
                $model->subAgentCall = [];
                $n1 = 0;
                foreach ($map['SubAgentCall'] as $item1) {
                    $model->subAgentCall[$n1] = subAgentCall::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['SubagentRunId'])) {
            $model->subagentRunId = $map['SubagentRunId'];
        }

        if (isset($map['Subtype'])) {
            $model->subtype = $map['Subtype'];
        }

        if (isset($map['ThreadId'])) {
            $model->threadId = $map['ThreadId'];
        }

        if (isset($map['Timestamp'])) {
            $model->timestamp = $map['Timestamp'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        if (isset($map['ToolCallId'])) {
            $model->toolCallId = $map['ToolCallId'];
        }

        if (isset($map['ToolCallName'])) {
            $model->toolCallName = $map['ToolCallName'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        if (isset($map['UiFunctionCall'])) {
            if (!empty($map['UiFunctionCall'])) {
                $model->uiFunctionCall = [];
                $n1 = 0;
                foreach ($map['UiFunctionCall'] as $item1) {
                    $model->uiFunctionCall[$n1] = uiFunctionCall::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Usage'])) {
            $model->usage = $map['Usage'];
        }

        if (isset($map['Value'])) {
            $model->value = $map['Value'];
        }

        return $model;
    }
}
