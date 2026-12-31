<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\SwitchBatchTaskTypeRequest;

use AlibabaCloud\Dara\Model;

class switchCommand extends Model
{
    /**
     * @var int
     */
    public $fileId;

    /**
     * @var int
     */
    public $projectId;

    /**
     * @var int
     */
    public $targetScheduleType;
    protected $_name = [
        'fileId' => 'FileId',
        'projectId' => 'ProjectId',
        'targetScheduleType' => 'TargetScheduleType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fileId) {
            $res['FileId'] = $this->fileId;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->targetScheduleType) {
            $res['TargetScheduleType'] = $this->targetScheduleType;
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
        if (isset($map['FileId'])) {
            $model->fileId = $map['FileId'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['TargetScheduleType'])) {
            $model->targetScheduleType = $map['TargetScheduleType'];
        }

        return $model;
    }
}
