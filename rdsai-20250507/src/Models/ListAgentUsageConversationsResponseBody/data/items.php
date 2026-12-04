<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models\ListAgentUsageConversationsResponseBody\data;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var string
     */
    public $alertTime;

    /**
     * @var string
     */
    public $channelId;

    /**
     * @var string
     */
    public $channelType;

    /**
     * @var string
     */
    public $conversationId;

    /**
     * @var string
     */
    public $flowId;

    /**
     * @var bool
     */
    public $isDeleted;

    /**
     * @var string
     */
    public $lastUsedAt;

    /**
     * @var string[]
     */
    public $models;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $recordType;

    /**
     * @var string
     */
    public $scheduleId;

    /**
     * @var string
     */
    public $scheduleName;

    /**
     * @var string
     */
    public $scheduledId;

    /**
     * @var string
     */
    public $source;

    /**
     * @var string
     */
    public $startedAt;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var string
     */
    public $totalCredits;

    /**
     * @var string
     */
    public $usageType;
    protected $_name = [
        'alertTime' => 'AlertTime',
        'channelId' => 'ChannelId',
        'channelType' => 'ChannelType',
        'conversationId' => 'ConversationId',
        'flowId' => 'FlowId',
        'isDeleted' => 'IsDeleted',
        'lastUsedAt' => 'LastUsedAt',
        'models' => 'Models',
        'name' => 'Name',
        'recordType' => 'RecordType',
        'scheduleId' => 'ScheduleId',
        'scheduleName' => 'ScheduleName',
        'scheduledId' => 'ScheduledId',
        'source' => 'Source',
        'startedAt' => 'StartedAt',
        'taskId' => 'TaskId',
        'totalCredits' => 'TotalCredits',
        'usageType' => 'UsageType',
    ];

    public function validate()
    {
        if (\is_array($this->models)) {
            Model::validateArray($this->models);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertTime) {
            $res['AlertTime'] = $this->alertTime;
        }

        if (null !== $this->channelId) {
            $res['ChannelId'] = $this->channelId;
        }

        if (null !== $this->channelType) {
            $res['ChannelType'] = $this->channelType;
        }

        if (null !== $this->conversationId) {
            $res['ConversationId'] = $this->conversationId;
        }

        if (null !== $this->flowId) {
            $res['FlowId'] = $this->flowId;
        }

        if (null !== $this->isDeleted) {
            $res['IsDeleted'] = $this->isDeleted;
        }

        if (null !== $this->lastUsedAt) {
            $res['LastUsedAt'] = $this->lastUsedAt;
        }

        if (null !== $this->models) {
            if (\is_array($this->models)) {
                $res['Models'] = [];
                $n1 = 0;
                foreach ($this->models as $item1) {
                    $res['Models'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->recordType) {
            $res['RecordType'] = $this->recordType;
        }

        if (null !== $this->scheduleId) {
            $res['ScheduleId'] = $this->scheduleId;
        }

        if (null !== $this->scheduleName) {
            $res['ScheduleName'] = $this->scheduleName;
        }

        if (null !== $this->scheduledId) {
            $res['ScheduledId'] = $this->scheduledId;
        }

        if (null !== $this->source) {
            $res['Source'] = $this->source;
        }

        if (null !== $this->startedAt) {
            $res['StartedAt'] = $this->startedAt;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->totalCredits) {
            $res['TotalCredits'] = $this->totalCredits;
        }

        if (null !== $this->usageType) {
            $res['UsageType'] = $this->usageType;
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
        if (isset($map['AlertTime'])) {
            $model->alertTime = $map['AlertTime'];
        }

        if (isset($map['ChannelId'])) {
            $model->channelId = $map['ChannelId'];
        }

        if (isset($map['ChannelType'])) {
            $model->channelType = $map['ChannelType'];
        }

        if (isset($map['ConversationId'])) {
            $model->conversationId = $map['ConversationId'];
        }

        if (isset($map['FlowId'])) {
            $model->flowId = $map['FlowId'];
        }

        if (isset($map['IsDeleted'])) {
            $model->isDeleted = $map['IsDeleted'];
        }

        if (isset($map['LastUsedAt'])) {
            $model->lastUsedAt = $map['LastUsedAt'];
        }

        if (isset($map['Models'])) {
            if (!empty($map['Models'])) {
                $model->models = [];
                $n1 = 0;
                foreach ($map['Models'] as $item1) {
                    $model->models[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['RecordType'])) {
            $model->recordType = $map['RecordType'];
        }

        if (isset($map['ScheduleId'])) {
            $model->scheduleId = $map['ScheduleId'];
        }

        if (isset($map['ScheduleName'])) {
            $model->scheduleName = $map['ScheduleName'];
        }

        if (isset($map['ScheduledId'])) {
            $model->scheduledId = $map['ScheduledId'];
        }

        if (isset($map['Source'])) {
            $model->source = $map['Source'];
        }

        if (isset($map['StartedAt'])) {
            $model->startedAt = $map['StartedAt'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['TotalCredits'])) {
            $model->totalCredits = $map['TotalCredits'];
        }

        if (isset($map['UsageType'])) {
            $model->usageType = $map['UsageType'];
        }

        return $model;
    }
}
