<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\ListRcaTasksResponseBody;

use AlibabaCloud\Dara\Model;

class taskList extends Model
{
    /**
     * @var string
     */
    public $alertId;

    /**
     * @var string
     */
    public $analysisResult;

    /**
     * @var string
     */
    public $digitalEmployeeName;

    /**
     * @var string
     */
    public $errorMessage;

    /**
     * @var string
     */
    public $incidentUuid;

    /**
     * @var string
     */
    public $regionId;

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
     * @var int
     */
    public $time;

    /**
     * @var string
     */
    public $triggerSource;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'alertId' => 'alertId',
        'analysisResult' => 'analysisResult',
        'digitalEmployeeName' => 'digitalEmployeeName',
        'errorMessage' => 'errorMessage',
        'incidentUuid' => 'incidentUuid',
        'regionId' => 'regionId',
        'status' => 'status',
        'taskId' => 'taskId',
        'threadId' => 'threadId',
        'time' => 'time',
        'triggerSource' => 'triggerSource',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertId) {
            $res['alertId'] = $this->alertId;
        }

        if (null !== $this->analysisResult) {
            $res['analysisResult'] = $this->analysisResult;
        }

        if (null !== $this->digitalEmployeeName) {
            $res['digitalEmployeeName'] = $this->digitalEmployeeName;
        }

        if (null !== $this->errorMessage) {
            $res['errorMessage'] = $this->errorMessage;
        }

        if (null !== $this->incidentUuid) {
            $res['incidentUuid'] = $this->incidentUuid;
        }

        if (null !== $this->regionId) {
            $res['regionId'] = $this->regionId;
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

        if (null !== $this->time) {
            $res['time'] = $this->time;
        }

        if (null !== $this->triggerSource) {
            $res['triggerSource'] = $this->triggerSource;
        }

        if (null !== $this->workspace) {
            $res['workspace'] = $this->workspace;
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
        if (isset($map['alertId'])) {
            $model->alertId = $map['alertId'];
        }

        if (isset($map['analysisResult'])) {
            $model->analysisResult = $map['analysisResult'];
        }

        if (isset($map['digitalEmployeeName'])) {
            $model->digitalEmployeeName = $map['digitalEmployeeName'];
        }

        if (isset($map['errorMessage'])) {
            $model->errorMessage = $map['errorMessage'];
        }

        if (isset($map['incidentUuid'])) {
            $model->incidentUuid = $map['incidentUuid'];
        }

        if (isset($map['regionId'])) {
            $model->regionId = $map['regionId'];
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

        if (isset($map['time'])) {
            $model->time = $map['time'];
        }

        if (isset($map['triggerSource'])) {
            $model->triggerSource = $map['triggerSource'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
