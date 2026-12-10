<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\ListFeatureTestingReferencesResponseBody\data;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var string
     */
    public $conversationId;

    /**
     * @var string
     */
    public $executionId;

    /**
     * @var string
     */
    public $featureId;

    /**
     * @var int
     */
    public $featureRevision;

    /**
     * @var string
     */
    public $referenceType;

    /**
     * @var string
     */
    public $reportId;

    /**
     * @var int
     */
    public $reportRevision;

    /**
     * @var string
     */
    public $taskId;
    protected $_name = [
        'conversationId' => 'ConversationId',
        'executionId' => 'ExecutionId',
        'featureId' => 'FeatureId',
        'featureRevision' => 'FeatureRevision',
        'referenceType' => 'ReferenceType',
        'reportId' => 'ReportId',
        'reportRevision' => 'ReportRevision',
        'taskId' => 'TaskId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->conversationId) {
            $res['ConversationId'] = $this->conversationId;
        }

        if (null !== $this->executionId) {
            $res['ExecutionId'] = $this->executionId;
        }

        if (null !== $this->featureId) {
            $res['FeatureId'] = $this->featureId;
        }

        if (null !== $this->featureRevision) {
            $res['FeatureRevision'] = $this->featureRevision;
        }

        if (null !== $this->referenceType) {
            $res['ReferenceType'] = $this->referenceType;
        }

        if (null !== $this->reportId) {
            $res['ReportId'] = $this->reportId;
        }

        if (null !== $this->reportRevision) {
            $res['ReportRevision'] = $this->reportRevision;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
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
        if (isset($map['ConversationId'])) {
            $model->conversationId = $map['ConversationId'];
        }

        if (isset($map['ExecutionId'])) {
            $model->executionId = $map['ExecutionId'];
        }

        if (isset($map['FeatureId'])) {
            $model->featureId = $map['FeatureId'];
        }

        if (isset($map['FeatureRevision'])) {
            $model->featureRevision = $map['FeatureRevision'];
        }

        if (isset($map['ReferenceType'])) {
            $model->referenceType = $map['ReferenceType'];
        }

        if (isset($map['ReportId'])) {
            $model->reportId = $map['ReportId'];
        }

        if (isset($map['ReportRevision'])) {
            $model->reportRevision = $map['ReportRevision'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        return $model;
    }
}
