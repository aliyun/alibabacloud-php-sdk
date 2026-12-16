<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListReferenceFilesResponseBody\data;

use AlibabaCloud\Dara\Model;

class referenceFiles extends Model
{
    /**
     * @var string
     */
    public $contentUrl;

    /**
     * @var int
     */
    public $createTime;

    /**
     * @var string
     */
    public $fileName;

    /**
     * @var int
     */
    public $fileSize;

    /**
     * @var int
     */
    public $modifyTime;

    /**
     * @var string
     */
    public $objectId;

    /**
     * @var int
     */
    public $projectId;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $uploadingStatus;
    protected $_name = [
        'contentUrl' => 'ContentUrl',
        'createTime' => 'CreateTime',
        'fileName' => 'FileName',
        'fileSize' => 'FileSize',
        'modifyTime' => 'ModifyTime',
        'objectId' => 'ObjectId',
        'projectId' => 'ProjectId',
        'regionId' => 'RegionId',
        'uploadingStatus' => 'UploadingStatus',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->contentUrl) {
            $res['ContentUrl'] = $this->contentUrl;
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->fileName) {
            $res['FileName'] = $this->fileName;
        }

        if (null !== $this->fileSize) {
            $res['FileSize'] = $this->fileSize;
        }

        if (null !== $this->modifyTime) {
            $res['ModifyTime'] = $this->modifyTime;
        }

        if (null !== $this->objectId) {
            $res['ObjectId'] = $this->objectId;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->uploadingStatus) {
            $res['UploadingStatus'] = $this->uploadingStatus;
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
        if (isset($map['ContentUrl'])) {
            $model->contentUrl = $map['ContentUrl'];
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['FileName'])) {
            $model->fileName = $map['FileName'];
        }

        if (isset($map['FileSize'])) {
            $model->fileSize = $map['FileSize'];
        }

        if (isset($map['ModifyTime'])) {
            $model->modifyTime = $map['ModifyTime'];
        }

        if (isset($map['ObjectId'])) {
            $model->objectId = $map['ObjectId'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['UploadingStatus'])) {
            $model->uploadingStatus = $map['UploadingStatus'];
        }

        return $model;
    }
}
