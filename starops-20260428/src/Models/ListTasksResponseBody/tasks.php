<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models\ListTasksResponseBody;

use AlibabaCloud\Dara\Model;

class tasks extends Model
{
    /**
     * @var string
     */
    public $artifacts;

    /**
     * @var string
     */
    public $blueprintId;

    /**
     * @var string
     */
    public $blueprintType;

    /**
     * @var string
     */
    public $endTime;

    /**
     * @var string
     */
    public $errorMessage;

    /**
     * @var string
     */
    public $missionName;

    /**
     * @var string
     */
    public $region;

    /**
     * @var string
     */
    public $startTime;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var string
     */
    public $threadId;

    /**
     * @var string
     */
    public $title;

    /**
     * @var string
     */
    public $triggerTime;
    protected $_name = [
        'artifacts' => 'artifacts',
        'blueprintId' => 'blueprintId',
        'blueprintType' => 'blueprintType',
        'endTime' => 'endTime',
        'errorMessage' => 'errorMessage',
        'missionName' => 'missionName',
        'region' => 'region',
        'startTime' => 'startTime',
        'status' => 'status',
        'taskId' => 'taskId',
        'threadId' => 'threadId',
        'title' => 'title',
        'triggerTime' => 'triggerTime',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->artifacts) {
            $res['artifacts'] = $this->artifacts;
        }

        if (null !== $this->blueprintId) {
            $res['blueprintId'] = $this->blueprintId;
        }

        if (null !== $this->blueprintType) {
            $res['blueprintType'] = $this->blueprintType;
        }

        if (null !== $this->endTime) {
            $res['endTime'] = $this->endTime;
        }

        if (null !== $this->errorMessage) {
            $res['errorMessage'] = $this->errorMessage;
        }

        if (null !== $this->missionName) {
            $res['missionName'] = $this->missionName;
        }

        if (null !== $this->region) {
            $res['region'] = $this->region;
        }

        if (null !== $this->startTime) {
            $res['startTime'] = $this->startTime;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->taskId) {
            $res['taskId'] = $this->taskId;
        }

        if (null !== $this->threadId) {
            $res['threadId'] = $this->threadId;
        }

        if (null !== $this->title) {
            $res['title'] = $this->title;
        }

        if (null !== $this->triggerTime) {
            $res['triggerTime'] = $this->triggerTime;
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
        if (isset($map['artifacts'])) {
            $model->artifacts = $map['artifacts'];
        }

        if (isset($map['blueprintId'])) {
            $model->blueprintId = $map['blueprintId'];
        }

        if (isset($map['blueprintType'])) {
            $model->blueprintType = $map['blueprintType'];
        }

        if (isset($map['endTime'])) {
            $model->endTime = $map['endTime'];
        }

        if (isset($map['errorMessage'])) {
            $model->errorMessage = $map['errorMessage'];
        }

        if (isset($map['missionName'])) {
            $model->missionName = $map['missionName'];
        }

        if (isset($map['region'])) {
            $model->region = $map['region'];
        }

        if (isset($map['startTime'])) {
            $model->startTime = $map['startTime'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['taskId'])) {
            $model->taskId = $map['taskId'];
        }

        if (isset($map['threadId'])) {
            $model->threadId = $map['threadId'];
        }

        if (isset($map['title'])) {
            $model->title = $map['title'];
        }

        if (isset($map['triggerTime'])) {
            $model->triggerTime = $map['triggerTime'];
        }

        return $model;
    }
}
