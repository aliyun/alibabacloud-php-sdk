<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetTestingTaskResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetTestingTaskResponseBody\data\reportRefs\taskRef;

class reportRefs extends Model
{
    /**
     * @var string
     */
    public $digest;

    /**
     * @var bool
     */
    public $isPrimary;

    /**
     * @var int
     */
    public $planRevision;

    /**
     * @var string
     */
    public $reportId;

    /**
     * @var int
     */
    public $revision;

    /**
     * @var taskRef
     */
    public $taskRef;
    protected $_name = [
        'digest' => 'Digest',
        'isPrimary' => 'IsPrimary',
        'planRevision' => 'PlanRevision',
        'reportId' => 'ReportId',
        'revision' => 'Revision',
        'taskRef' => 'TaskRef',
    ];

    public function validate()
    {
        if (null !== $this->taskRef) {
            $this->taskRef->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->digest) {
            $res['Digest'] = $this->digest;
        }

        if (null !== $this->isPrimary) {
            $res['IsPrimary'] = $this->isPrimary;
        }

        if (null !== $this->planRevision) {
            $res['PlanRevision'] = $this->planRevision;
        }

        if (null !== $this->reportId) {
            $res['ReportId'] = $this->reportId;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
        }

        if (null !== $this->taskRef) {
            $res['TaskRef'] = null !== $this->taskRef ? $this->taskRef->toArray($noStream) : $this->taskRef;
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
        if (isset($map['Digest'])) {
            $model->digest = $map['Digest'];
        }

        if (isset($map['IsPrimary'])) {
            $model->isPrimary = $map['IsPrimary'];
        }

        if (isset($map['PlanRevision'])) {
            $model->planRevision = $map['PlanRevision'];
        }

        if (isset($map['ReportId'])) {
            $model->reportId = $map['ReportId'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        if (isset($map['TaskRef'])) {
            $model->taskRef = taskRef::fromMap($map['TaskRef']);
        }

        return $model;
    }
}
