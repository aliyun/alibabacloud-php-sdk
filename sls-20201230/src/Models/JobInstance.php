<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models;

use AlibabaCloud\Dara\Model;

class JobInstance extends Model
{
    /**
     * @var int
     */
    public $beginTimeInMillis;

    /**
     * @var int
     */
    public $createTimeInMillis;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $errorCode;

    /**
     * @var string
     */
    public $errorMessage;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $jobName;

    /**
     * @var string
     */
    public $jobScheduleId;

    /**
     * @var string
     */
    public $result;

    /**
     * @var int
     */
    public $scheduleTimeInMillis;

    /**
     * @var string
     */
    public $state;

    /**
     * @var string
     */
    public $summary;

    /**
     * @var int
     */
    public $updateTimeInMillis;
    protected $_name = [
        'beginTimeInMillis' => 'beginTimeInMillis',
        'createTimeInMillis' => 'createTimeInMillis',
        'description' => 'description',
        'displayName' => 'displayName',
        'errorCode' => 'errorCode',
        'errorMessage' => 'errorMessage',
        'instanceId' => 'instanceId',
        'jobName' => 'jobName',
        'jobScheduleId' => 'jobScheduleId',
        'result' => 'result',
        'scheduleTimeInMillis' => 'scheduleTimeInMillis',
        'state' => 'state',
        'summary' => 'summary',
        'updateTimeInMillis' => 'updateTimeInMillis',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->beginTimeInMillis) {
            $res['beginTimeInMillis'] = $this->beginTimeInMillis;
        }

        if (null !== $this->createTimeInMillis) {
            $res['createTimeInMillis'] = $this->createTimeInMillis;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->displayName) {
            $res['displayName'] = $this->displayName;
        }

        if (null !== $this->errorCode) {
            $res['errorCode'] = $this->errorCode;
        }

        if (null !== $this->errorMessage) {
            $res['errorMessage'] = $this->errorMessage;
        }

        if (null !== $this->instanceId) {
            $res['instanceId'] = $this->instanceId;
        }

        if (null !== $this->jobName) {
            $res['jobName'] = $this->jobName;
        }

        if (null !== $this->jobScheduleId) {
            $res['jobScheduleId'] = $this->jobScheduleId;
        }

        if (null !== $this->result) {
            $res['result'] = $this->result;
        }

        if (null !== $this->scheduleTimeInMillis) {
            $res['scheduleTimeInMillis'] = $this->scheduleTimeInMillis;
        }

        if (null !== $this->state) {
            $res['state'] = $this->state;
        }

        if (null !== $this->summary) {
            $res['summary'] = $this->summary;
        }

        if (null !== $this->updateTimeInMillis) {
            $res['updateTimeInMillis'] = $this->updateTimeInMillis;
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
        if (isset($map['beginTimeInMillis'])) {
            $model->beginTimeInMillis = $map['beginTimeInMillis'];
        }

        if (isset($map['createTimeInMillis'])) {
            $model->createTimeInMillis = $map['createTimeInMillis'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['displayName'])) {
            $model->displayName = $map['displayName'];
        }

        if (isset($map['errorCode'])) {
            $model->errorCode = $map['errorCode'];
        }

        if (isset($map['errorMessage'])) {
            $model->errorMessage = $map['errorMessage'];
        }

        if (isset($map['instanceId'])) {
            $model->instanceId = $map['instanceId'];
        }

        if (isset($map['jobName'])) {
            $model->jobName = $map['jobName'];
        }

        if (isset($map['jobScheduleId'])) {
            $model->jobScheduleId = $map['jobScheduleId'];
        }

        if (isset($map['result'])) {
            $model->result = $map['result'];
        }

        if (isset($map['scheduleTimeInMillis'])) {
            $model->scheduleTimeInMillis = $map['scheduleTimeInMillis'];
        }

        if (isset($map['state'])) {
            $model->state = $map['state'];
        }

        if (isset($map['summary'])) {
            $model->summary = $map['summary'];
        }

        if (isset($map['updateTimeInMillis'])) {
            $model->updateTimeInMillis = $map['updateTimeInMillis'];
        }

        return $model;
    }
}
