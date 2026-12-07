<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OpenAgent\V20260801\Models\ListArtifactsResponseBody\data;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var string
     */
    public $fileType;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $jobExecutionId;

    /**
     * @var string
     */
    public $jobScheduleId;

    /**
     * @var string
     */
    public $modifiedAt;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $path;

    /**
     * @var string
     */
    public $sessionId;

    /**
     * @var string
     */
    public $sourceName;

    /**
     * @var string
     */
    public $sourceType;
    protected $_name = [
        'fileType' => 'fileType',
        'id' => 'id',
        'jobExecutionId' => 'jobExecutionId',
        'jobScheduleId' => 'jobScheduleId',
        'modifiedAt' => 'modifiedAt',
        'name' => 'name',
        'path' => 'path',
        'sessionId' => 'sessionId',
        'sourceName' => 'sourceName',
        'sourceType' => 'sourceType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fileType) {
            $res['fileType'] = $this->fileType;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->jobExecutionId) {
            $res['jobExecutionId'] = $this->jobExecutionId;
        }

        if (null !== $this->jobScheduleId) {
            $res['jobScheduleId'] = $this->jobScheduleId;
        }

        if (null !== $this->modifiedAt) {
            $res['modifiedAt'] = $this->modifiedAt;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->path) {
            $res['path'] = $this->path;
        }

        if (null !== $this->sessionId) {
            $res['sessionId'] = $this->sessionId;
        }

        if (null !== $this->sourceName) {
            $res['sourceName'] = $this->sourceName;
        }

        if (null !== $this->sourceType) {
            $res['sourceType'] = $this->sourceType;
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
        if (isset($map['fileType'])) {
            $model->fileType = $map['fileType'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['jobExecutionId'])) {
            $model->jobExecutionId = $map['jobExecutionId'];
        }

        if (isset($map['jobScheduleId'])) {
            $model->jobScheduleId = $map['jobScheduleId'];
        }

        if (isset($map['modifiedAt'])) {
            $model->modifiedAt = $map['modifiedAt'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['path'])) {
            $model->path = $map['path'];
        }

        if (isset($map['sessionId'])) {
            $model->sessionId = $map['sessionId'];
        }

        if (isset($map['sourceName'])) {
            $model->sourceName = $map['sourceName'];
        }

        if (isset($map['sourceType'])) {
            $model->sourceType = $map['sourceType'];
        }

        return $model;
    }
}
