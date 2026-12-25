<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\GetAgentSessionArtifactMetaResponseBody\jsonRpcResponse;

use AlibabaCloud\Dara\Model;

class result extends Model
{
    /**
     * @var string
     */
    public $artifactContent;

    /**
     * @var string
     */
    public $artifactId;

    /**
     * @var string
     */
    public $artifactName;

    /**
     * @var string
     */
    public $artifactPath;

    /**
     * @var string
     */
    public $artifactType;

    /**
     * @var string
     */
    public $downloadUrl;

    /**
     * @var string
     */
    public $downloadUrlExpireTime;

    /**
     * @var int
     */
    public $fileSize;
    protected $_name = [
        'artifactContent' => 'ArtifactContent',
        'artifactId' => 'ArtifactId',
        'artifactName' => 'ArtifactName',
        'artifactPath' => 'ArtifactPath',
        'artifactType' => 'ArtifactType',
        'downloadUrl' => 'DownloadUrl',
        'downloadUrlExpireTime' => 'DownloadUrlExpireTime',
        'fileSize' => 'FileSize',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->artifactContent) {
            $res['ArtifactContent'] = $this->artifactContent;
        }

        if (null !== $this->artifactId) {
            $res['ArtifactId'] = $this->artifactId;
        }

        if (null !== $this->artifactName) {
            $res['ArtifactName'] = $this->artifactName;
        }

        if (null !== $this->artifactPath) {
            $res['ArtifactPath'] = $this->artifactPath;
        }

        if (null !== $this->artifactType) {
            $res['ArtifactType'] = $this->artifactType;
        }

        if (null !== $this->downloadUrl) {
            $res['DownloadUrl'] = $this->downloadUrl;
        }

        if (null !== $this->downloadUrlExpireTime) {
            $res['DownloadUrlExpireTime'] = $this->downloadUrlExpireTime;
        }

        if (null !== $this->fileSize) {
            $res['FileSize'] = $this->fileSize;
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
        if (isset($map['ArtifactContent'])) {
            $model->artifactContent = $map['ArtifactContent'];
        }

        if (isset($map['ArtifactId'])) {
            $model->artifactId = $map['ArtifactId'];
        }

        if (isset($map['ArtifactName'])) {
            $model->artifactName = $map['ArtifactName'];
        }

        if (isset($map['ArtifactPath'])) {
            $model->artifactPath = $map['ArtifactPath'];
        }

        if (isset($map['ArtifactType'])) {
            $model->artifactType = $map['ArtifactType'];
        }

        if (isset($map['DownloadUrl'])) {
            $model->downloadUrl = $map['DownloadUrl'];
        }

        if (isset($map['DownloadUrlExpireTime'])) {
            $model->downloadUrlExpireTime = $map['DownloadUrlExpireTime'];
        }

        if (isset($map['FileSize'])) {
            $model->fileSize = $map['FileSize'];
        }

        return $model;
    }
}
