<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetReportRequest\taskRef;

class GetReportRequest extends Model
{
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

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'reportId' => 'ReportId',
        'revision' => 'Revision',
        'taskRef' => 'TaskRef',
        'workspaceId' => 'WorkspaceId',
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
        if (null !== $this->reportId) {
            $res['ReportId'] = $this->reportId;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
        }

        if (null !== $this->taskRef) {
            $res['TaskRef'] = null !== $this->taskRef ? $this->taskRef->toArray($noStream) : $this->taskRef;
        }

        if (null !== $this->workspaceId) {
            $res['WorkspaceId'] = $this->workspaceId;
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
        if (isset($map['ReportId'])) {
            $model->reportId = $map['ReportId'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        if (isset($map['TaskRef'])) {
            $model->taskRef = taskRef::fromMap($map['TaskRef']);
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
