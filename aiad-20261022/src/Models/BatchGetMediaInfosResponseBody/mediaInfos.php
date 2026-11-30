<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aiad\V20261022\Models\BatchGetMediaInfosResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Aiad\V20261022\Models\BatchGetMediaInfosResponseBody\mediaInfos\watermark;

class mediaInfos extends Model
{
    /**
     * @var string
     */
    public $coverUrl;

    /**
     * @var int
     */
    public $creationTime;

    /**
     * @var int
     */
    public $durationMs;

    /**
     * @var string[]
     */
    public $dynamicMetadata;

    /**
     * @var string
     */
    public $fileName;

    /**
     * @var int
     */
    public $fileSize;

    /**
     * @var string
     */
    public $fileUrl;

    /**
     * @var int
     */
    public $height;

    /**
     * @var string
     */
    public $mediaId;

    /**
     * @var string
     */
    public $mediaType;

    /**
     * @var string
     */
    public $sourceType;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $title;

    /**
     * @var watermark
     */
    public $watermark;

    /**
     * @var int
     */
    public $width;
    protected $_name = [
        'coverUrl' => 'CoverUrl',
        'creationTime' => 'CreationTime',
        'durationMs' => 'DurationMs',
        'dynamicMetadata' => 'DynamicMetadata',
        'fileName' => 'FileName',
        'fileSize' => 'FileSize',
        'fileUrl' => 'FileUrl',
        'height' => 'Height',
        'mediaId' => 'MediaId',
        'mediaType' => 'MediaType',
        'sourceType' => 'SourceType',
        'status' => 'Status',
        'title' => 'Title',
        'watermark' => 'Watermark',
        'width' => 'Width',
    ];

    public function validate()
    {
        if (\is_array($this->dynamicMetadata)) {
            Model::validateArray($this->dynamicMetadata);
        }
        if (null !== $this->watermark) {
            $this->watermark->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->coverUrl) {
            $res['CoverUrl'] = $this->coverUrl;
        }

        if (null !== $this->creationTime) {
            $res['CreationTime'] = $this->creationTime;
        }

        if (null !== $this->durationMs) {
            $res['DurationMs'] = $this->durationMs;
        }

        if (null !== $this->dynamicMetadata) {
            if (\is_array($this->dynamicMetadata)) {
                $res['DynamicMetadata'] = [];
                foreach ($this->dynamicMetadata as $key1 => $value1) {
                    $res['DynamicMetadata'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->fileName) {
            $res['FileName'] = $this->fileName;
        }

        if (null !== $this->fileSize) {
            $res['FileSize'] = $this->fileSize;
        }

        if (null !== $this->fileUrl) {
            $res['FileUrl'] = $this->fileUrl;
        }

        if (null !== $this->height) {
            $res['Height'] = $this->height;
        }

        if (null !== $this->mediaId) {
            $res['MediaId'] = $this->mediaId;
        }

        if (null !== $this->mediaType) {
            $res['MediaType'] = $this->mediaType;
        }

        if (null !== $this->sourceType) {
            $res['SourceType'] = $this->sourceType;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
        }

        if (null !== $this->watermark) {
            $res['Watermark'] = null !== $this->watermark ? $this->watermark->toArray($noStream) : $this->watermark;
        }

        if (null !== $this->width) {
            $res['Width'] = $this->width;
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
        if (isset($map['CoverUrl'])) {
            $model->coverUrl = $map['CoverUrl'];
        }

        if (isset($map['CreationTime'])) {
            $model->creationTime = $map['CreationTime'];
        }

        if (isset($map['DurationMs'])) {
            $model->durationMs = $map['DurationMs'];
        }

        if (isset($map['DynamicMetadata'])) {
            if (!empty($map['DynamicMetadata'])) {
                $model->dynamicMetadata = [];
                foreach ($map['DynamicMetadata'] as $key1 => $value1) {
                    $model->dynamicMetadata[$key1] = $value1;
                }
            }
        }

        if (isset($map['FileName'])) {
            $model->fileName = $map['FileName'];
        }

        if (isset($map['FileSize'])) {
            $model->fileSize = $map['FileSize'];
        }

        if (isset($map['FileUrl'])) {
            $model->fileUrl = $map['FileUrl'];
        }

        if (isset($map['Height'])) {
            $model->height = $map['Height'];
        }

        if (isset($map['MediaId'])) {
            $model->mediaId = $map['MediaId'];
        }

        if (isset($map['MediaType'])) {
            $model->mediaType = $map['MediaType'];
        }

        if (isset($map['SourceType'])) {
            $model->sourceType = $map['SourceType'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        if (isset($map['Watermark'])) {
            $model->watermark = watermark::fromMap($map['Watermark']);
        }

        if (isset($map['Width'])) {
            $model->width = $map['Width'];
        }

        return $model;
    }
}
