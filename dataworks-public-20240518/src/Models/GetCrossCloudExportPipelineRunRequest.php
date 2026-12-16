<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models;

use AlibabaCloud\Dara\Model;

class GetCrossCloudExportPipelineRunRequest extends Model
{
    /**
     * @var string
     */
    public $exportPipelineRunId;

    /**
     * @var int
     */
    public $projectId;
    protected $_name = [
        'exportPipelineRunId' => 'ExportPipelineRunId',
        'projectId' => 'ProjectId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->exportPipelineRunId) {
            $res['ExportPipelineRunId'] = $this->exportPipelineRunId;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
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
        if (isset($map['ExportPipelineRunId'])) {
            $model->exportPipelineRunId = $map['ExportPipelineRunId'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        return $model;
    }
}
