<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\DownloadProtectedOriginalPartResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $assetId;

    /**
     * @var string
     */
    public $contentBase64;

    /**
     * @var string
     */
    public $fileName;

    /**
     * @var string
     */
    public $fileSha256;

    /**
     * @var int
     */
    public $fileSize;

    /**
     * @var int
     */
    public $partCount;

    /**
     * @var int
     */
    public $partNumber;

    /**
     * @var string
     */
    public $partSha256;
    protected $_name = [
        'assetId' => 'assetId',
        'contentBase64' => 'contentBase64',
        'fileName' => 'fileName',
        'fileSha256' => 'fileSha256',
        'fileSize' => 'fileSize',
        'partCount' => 'partCount',
        'partNumber' => 'partNumber',
        'partSha256' => 'partSha256',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assetId) {
            $res['assetId'] = $this->assetId;
        }

        if (null !== $this->contentBase64) {
            $res['contentBase64'] = $this->contentBase64;
        }

        if (null !== $this->fileName) {
            $res['fileName'] = $this->fileName;
        }

        if (null !== $this->fileSha256) {
            $res['fileSha256'] = $this->fileSha256;
        }

        if (null !== $this->fileSize) {
            $res['fileSize'] = $this->fileSize;
        }

        if (null !== $this->partCount) {
            $res['partCount'] = $this->partCount;
        }

        if (null !== $this->partNumber) {
            $res['partNumber'] = $this->partNumber;
        }

        if (null !== $this->partSha256) {
            $res['partSha256'] = $this->partSha256;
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
        if (isset($map['assetId'])) {
            $model->assetId = $map['assetId'];
        }

        if (isset($map['contentBase64'])) {
            $model->contentBase64 = $map['contentBase64'];
        }

        if (isset($map['fileName'])) {
            $model->fileName = $map['fileName'];
        }

        if (isset($map['fileSha256'])) {
            $model->fileSha256 = $map['fileSha256'];
        }

        if (isset($map['fileSize'])) {
            $model->fileSize = $map['fileSize'];
        }

        if (isset($map['partCount'])) {
            $model->partCount = $map['partCount'];
        }

        if (isset($map['partNumber'])) {
            $model->partNumber = $map['partNumber'];
        }

        if (isset($map['partSha256'])) {
            $model->partSha256 = $map['partSha256'];
        }

        return $model;
    }
}
