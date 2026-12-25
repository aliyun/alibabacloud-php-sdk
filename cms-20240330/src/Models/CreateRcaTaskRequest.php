<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class CreateRcaTaskRequest extends Model
{
    /**
     * @var string
     */
    public $alertRuleId;

    /**
     * @var string
     */
    public $digitalEmployeeName;

    /**
     * @var string
     */
    public $incidentUuid;

    /**
     * @var string
     */
    public $rcaRegionId;

    /**
     * @var string
     */
    public $threadId;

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
        'digitalEmployeeName' => 'digitalEmployeeName',
        'incidentUuid' => 'incidentUuid',
        'rcaRegionId' => 'rcaRegionId',
        'threadId' => 'threadId',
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

        if (null !== $this->digitalEmployeeName) {
            $res['digitalEmployeeName'] = $this->digitalEmployeeName;
        }

        if (null !== $this->incidentUuid) {
            $res['incidentUuid'] = $this->incidentUuid;
        }

        if (null !== $this->rcaRegionId) {
            $res['rcaRegionId'] = $this->rcaRegionId;
        }

        if (null !== $this->threadId) {
            $res['threadId'] = $this->threadId;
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

        if (isset($map['digitalEmployeeName'])) {
            $model->digitalEmployeeName = $map['digitalEmployeeName'];
        }

        if (isset($map['incidentUuid'])) {
            $model->incidentUuid = $map['incidentUuid'];
        }

        if (isset($map['rcaRegionId'])) {
            $model->rcaRegionId = $map['rcaRegionId'];
        }

        if (isset($map['threadId'])) {
            $model->threadId = $map['threadId'];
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
