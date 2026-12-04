<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\ListSimilarJobInfosResponseBody\data;

use AlibabaCloud\Dara\Model;

class jobInfoList extends Model
{
    /**
     * @var float
     */
    public $cu;

    /**
     * @var int
     */
    public $cuUsage;

    /**
     * @var string
     */
    public $extNodeId;

    /**
     * @var string
     */
    public $extNodeName;

    /**
     * @var float
     */
    public $inputBytes;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $jobOwner;

    /**
     * @var string
     */
    public $jobType;

    /**
     * @var int
     */
    public $memoryUsage;

    /**
     * @var int
     */
    public $priority;

    /**
     * @var string
     */
    public $project;

    /**
     * @var string
     */
    public $quotaNickname;

    /**
     * @var string
     */
    public $quotaType;

    /**
     * @var int
     */
    public $runningTime;

    /**
     * @var string
     */
    public $signature;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int
     */
    public $submittedAtTime;

    /**
     * @var string
     */
    public $taskName;

    /**
     * @var int
     */
    public $waitingTime;
    protected $_name = [
        'cu' => 'cu',
        'cuUsage' => 'cuUsage',
        'extNodeId' => 'extNodeId',
        'extNodeName' => 'extNodeName',
        'inputBytes' => 'inputBytes',
        'instanceId' => 'instanceId',
        'jobOwner' => 'jobOwner',
        'jobType' => 'jobType',
        'memoryUsage' => 'memoryUsage',
        'priority' => 'priority',
        'project' => 'project',
        'quotaNickname' => 'quotaNickname',
        'quotaType' => 'quotaType',
        'runningTime' => 'runningTime',
        'signature' => 'signature',
        'status' => 'status',
        'submittedAtTime' => 'submittedAtTime',
        'taskName' => 'taskName',
        'waitingTime' => 'waitingTime',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cu) {
            $res['cu'] = $this->cu;
        }

        if (null !== $this->cuUsage) {
            $res['cuUsage'] = $this->cuUsage;
        }

        if (null !== $this->extNodeId) {
            $res['extNodeId'] = $this->extNodeId;
        }

        if (null !== $this->extNodeName) {
            $res['extNodeName'] = $this->extNodeName;
        }

        if (null !== $this->inputBytes) {
            $res['inputBytes'] = $this->inputBytes;
        }

        if (null !== $this->instanceId) {
            $res['instanceId'] = $this->instanceId;
        }

        if (null !== $this->jobOwner) {
            $res['jobOwner'] = $this->jobOwner;
        }

        if (null !== $this->jobType) {
            $res['jobType'] = $this->jobType;
        }

        if (null !== $this->memoryUsage) {
            $res['memoryUsage'] = $this->memoryUsage;
        }

        if (null !== $this->priority) {
            $res['priority'] = $this->priority;
        }

        if (null !== $this->project) {
            $res['project'] = $this->project;
        }

        if (null !== $this->quotaNickname) {
            $res['quotaNickname'] = $this->quotaNickname;
        }

        if (null !== $this->quotaType) {
            $res['quotaType'] = $this->quotaType;
        }

        if (null !== $this->runningTime) {
            $res['runningTime'] = $this->runningTime;
        }

        if (null !== $this->signature) {
            $res['signature'] = $this->signature;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->submittedAtTime) {
            $res['submittedAtTime'] = $this->submittedAtTime;
        }

        if (null !== $this->taskName) {
            $res['taskName'] = $this->taskName;
        }

        if (null !== $this->waitingTime) {
            $res['waitingTime'] = $this->waitingTime;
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
        if (isset($map['cu'])) {
            $model->cu = $map['cu'];
        }

        if (isset($map['cuUsage'])) {
            $model->cuUsage = $map['cuUsage'];
        }

        if (isset($map['extNodeId'])) {
            $model->extNodeId = $map['extNodeId'];
        }

        if (isset($map['extNodeName'])) {
            $model->extNodeName = $map['extNodeName'];
        }

        if (isset($map['inputBytes'])) {
            $model->inputBytes = $map['inputBytes'];
        }

        if (isset($map['instanceId'])) {
            $model->instanceId = $map['instanceId'];
        }

        if (isset($map['jobOwner'])) {
            $model->jobOwner = $map['jobOwner'];
        }

        if (isset($map['jobType'])) {
            $model->jobType = $map['jobType'];
        }

        if (isset($map['memoryUsage'])) {
            $model->memoryUsage = $map['memoryUsage'];
        }

        if (isset($map['priority'])) {
            $model->priority = $map['priority'];
        }

        if (isset($map['project'])) {
            $model->project = $map['project'];
        }

        if (isset($map['quotaNickname'])) {
            $model->quotaNickname = $map['quotaNickname'];
        }

        if (isset($map['quotaType'])) {
            $model->quotaType = $map['quotaType'];
        }

        if (isset($map['runningTime'])) {
            $model->runningTime = $map['runningTime'];
        }

        if (isset($map['signature'])) {
            $model->signature = $map['signature'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['submittedAtTime'])) {
            $model->submittedAtTime = $map['submittedAtTime'];
        }

        if (isset($map['taskName'])) {
            $model->taskName = $map['taskName'];
        }

        if (isset($map['waitingTime'])) {
            $model->waitingTime = $map['waitingTime'];
        }

        return $model;
    }
}
