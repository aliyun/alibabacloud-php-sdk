<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\BDRC\V20230808\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\BDRC\V20230808\Models\StreamAgentEventsResponseBody\delta;

class StreamAgentEventsResponseBody extends Model
{
    /**
     * @var AgentEventContent[]
     */
    public $content;

    /**
     * @var string
     */
    public $contentType;

    /**
     * @var delta
     */
    public $delta;

    /**
     * @var string
     */
    public $eventId;

    /**
     * @var string
     */
    public $fileId;

    /**
     * @var string
     */
    public $input;

    /**
     * @var bool
     */
    public $isError;

    /**
     * @var string
     */
    public $mcpToolUseId;

    /**
     * @var string
     */
    public $modelRequestStartId;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $originalFilename;

    /**
     * @var int
     */
    public $processedTime;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var int
     */
    public $size;

    /**
     * @var string
     */
    public $skillPath;

    /**
     * @var AgentEventStopReason
     */
    public $stopReason;

    /**
     * @var string
     */
    public $toolUseId;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'content' => 'Content',
        'contentType' => 'ContentType',
        'delta' => 'Delta',
        'eventId' => 'EventId',
        'fileId' => 'FileId',
        'input' => 'Input',
        'isError' => 'IsError',
        'mcpToolUseId' => 'McpToolUseId',
        'modelRequestStartId' => 'ModelRequestStartId',
        'name' => 'Name',
        'originalFilename' => 'OriginalFilename',
        'processedTime' => 'ProcessedTime',
        'requestId' => 'RequestId',
        'size' => 'Size',
        'skillPath' => 'SkillPath',
        'stopReason' => 'StopReason',
        'toolUseId' => 'ToolUseId',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (\is_array($this->content)) {
            Model::validateArray($this->content);
        }
        if (null !== $this->delta) {
            $this->delta->validate();
        }
        if (null !== $this->stopReason) {
            $this->stopReason->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->content) {
            if (\is_array($this->content)) {
                $res['Content'] = [];
                $n1 = 0;
                foreach ($this->content as $item1) {
                    $res['Content'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->contentType) {
            $res['ContentType'] = $this->contentType;
        }

        if (null !== $this->delta) {
            $res['Delta'] = null !== $this->delta ? $this->delta->toArray($noStream) : $this->delta;
        }

        if (null !== $this->eventId) {
            $res['EventId'] = $this->eventId;
        }

        if (null !== $this->fileId) {
            $res['FileId'] = $this->fileId;
        }

        if (null !== $this->input) {
            $res['Input'] = $this->input;
        }

        if (null !== $this->isError) {
            $res['IsError'] = $this->isError;
        }

        if (null !== $this->mcpToolUseId) {
            $res['McpToolUseId'] = $this->mcpToolUseId;
        }

        if (null !== $this->modelRequestStartId) {
            $res['ModelRequestStartId'] = $this->modelRequestStartId;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->originalFilename) {
            $res['OriginalFilename'] = $this->originalFilename;
        }

        if (null !== $this->processedTime) {
            $res['ProcessedTime'] = $this->processedTime;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->size) {
            $res['Size'] = $this->size;
        }

        if (null !== $this->skillPath) {
            $res['SkillPath'] = $this->skillPath;
        }

        if (null !== $this->stopReason) {
            $res['StopReason'] = null !== $this->stopReason ? $this->stopReason->toArray($noStream) : $this->stopReason;
        }

        if (null !== $this->toolUseId) {
            $res['ToolUseId'] = $this->toolUseId;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['Content'])) {
            if (!empty($map['Content'])) {
                $model->content = [];
                $n1 = 0;
                foreach ($map['Content'] as $item1) {
                    $model->content[$n1] = AgentEventContent::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ContentType'])) {
            $model->contentType = $map['ContentType'];
        }

        if (isset($map['Delta'])) {
            $model->delta = delta::fromMap($map['Delta']);
        }

        if (isset($map['EventId'])) {
            $model->eventId = $map['EventId'];
        }

        if (isset($map['FileId'])) {
            $model->fileId = $map['FileId'];
        }

        if (isset($map['Input'])) {
            $model->input = $map['Input'];
        }

        if (isset($map['IsError'])) {
            $model->isError = $map['IsError'];
        }

        if (isset($map['McpToolUseId'])) {
            $model->mcpToolUseId = $map['McpToolUseId'];
        }

        if (isset($map['ModelRequestStartId'])) {
            $model->modelRequestStartId = $map['ModelRequestStartId'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['OriginalFilename'])) {
            $model->originalFilename = $map['OriginalFilename'];
        }

        if (isset($map['ProcessedTime'])) {
            $model->processedTime = $map['ProcessedTime'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Size'])) {
            $model->size = $map['Size'];
        }

        if (isset($map['SkillPath'])) {
            $model->skillPath = $map['SkillPath'];
        }

        if (isset($map['StopReason'])) {
            $model->stopReason = AgentEventStopReason::fromMap($map['StopReason']);
        }

        if (isset($map['ToolUseId'])) {
            $model->toolUseId = $map['ToolUseId'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
