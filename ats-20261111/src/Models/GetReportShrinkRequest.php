<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models;

use AlibabaCloud\Dara\Model;

class GetReportShrinkRequest extends Model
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
     * @var string
     */
    public $taskRefShrink;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'reportId' => 'ReportId',
        'revision' => 'Revision',
        'taskRefShrink' => 'TaskRef',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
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

        if (null !== $this->taskRefShrink) {
            $res['TaskRef'] = $this->taskRefShrink;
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
            $model->taskRefShrink = $map['TaskRef'];
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
