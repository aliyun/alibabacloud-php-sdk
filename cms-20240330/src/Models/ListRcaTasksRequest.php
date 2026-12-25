<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListRcaTasksRequest extends Model
{
    /**
     * @var string
     */
    public $alertRuleId;

    /**
     * @var string
     */
    public $incidentUuid;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var string
     */
    public $transId;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'alertRuleId' => 'alertRuleId',
        'incidentUuid' => 'incidentUuid',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'taskId' => 'taskId',
        'transId' => 'transId',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertRuleId) {
            $res['alertRuleId'] = $this->alertRuleId;
        }

        if (null !== $this->incidentUuid) {
            $res['incidentUuid'] = $this->incidentUuid;
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
        }

        if (null !== $this->taskId) {
            $res['taskId'] = $this->taskId;
        }

        if (null !== $this->transId) {
            $res['transId'] = $this->transId;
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
        if (isset($map['alertRuleId'])) {
            $model->alertRuleId = $map['alertRuleId'];
        }

        if (isset($map['incidentUuid'])) {
            $model->incidentUuid = $map['incidentUuid'];
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        if (isset($map['taskId'])) {
            $model->taskId = $map['taskId'];
        }

        if (isset($map['transId'])) {
            $model->transId = $map['transId'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
