<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models\GetMontageJobResponseBody;

use AlibabaCloud\Dara\Model;

class montageJob extends Model
{
    /**
     * @var string
     */
    public $jobId;

    /**
     * @var string
     */
    public $projectId;

    /**
     * @var string
     */
    public $resultUrls;

    /**
     * @var string
     */
    public $stage;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $timelines;
    protected $_name = [
        'jobId' => 'JobId',
        'projectId' => 'ProjectId',
        'resultUrls' => 'ResultUrls',
        'stage' => 'Stage',
        'status' => 'Status',
        'timelines' => 'Timelines',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->jobId) {
            $res['JobId'] = $this->jobId;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->resultUrls) {
            $res['ResultUrls'] = $this->resultUrls;
        }

        if (null !== $this->stage) {
            $res['Stage'] = $this->stage;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->timelines) {
            $res['Timelines'] = $this->timelines;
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
        if (isset($map['JobId'])) {
            $model->jobId = $map['JobId'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['ResultUrls'])) {
            $model->resultUrls = $map['ResultUrls'];
        }

        if (isset($map['Stage'])) {
            $model->stage = $map['Stage'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Timelines'])) {
            $model->timelines = $map['Timelines'];
        }

        return $model;
    }
}
