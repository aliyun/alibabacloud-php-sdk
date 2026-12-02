<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20170525\Models;

use AlibabaCloud\Dara\Model;

class CreateRCSAssetRequest extends Model
{
    /**
     * @var string
     */
    public $assetFileOssKey;

    /**
     * @var int
     */
    public $assetFileType;

    /**
     * @var string
     */
    public $signName;

    /**
     * @var string
     */
    public $thumbnailFileOssKey;
    protected $_name = [
        'assetFileOssKey' => 'AssetFileOssKey',
        'assetFileType' => 'AssetFileType',
        'signName' => 'SignName',
        'thumbnailFileOssKey' => 'ThumbnailFileOssKey',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assetFileOssKey) {
            $res['AssetFileOssKey'] = $this->assetFileOssKey;
        }

        if (null !== $this->assetFileType) {
            $res['AssetFileType'] = $this->assetFileType;
        }

        if (null !== $this->signName) {
            $res['SignName'] = $this->signName;
        }

        if (null !== $this->thumbnailFileOssKey) {
            $res['ThumbnailFileOssKey'] = $this->thumbnailFileOssKey;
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
        if (isset($map['AssetFileOssKey'])) {
            $model->assetFileOssKey = $map['AssetFileOssKey'];
        }

        if (isset($map['AssetFileType'])) {
            $model->assetFileType = $map['AssetFileType'];
        }

        if (isset($map['SignName'])) {
            $model->signName = $map['SignName'];
        }

        if (isset($map['ThumbnailFileOssKey'])) {
            $model->thumbnailFileOssKey = $map['ThumbnailFileOssKey'];
        }

        return $model;
    }
}
