<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\ListChunksResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\ListChunksResponseBody\items\location;

class items extends Model
{
    /**
     * @var string
     */
    public $assetId;

    /**
     * @var int
     */
    public $chunkSeq;

    /**
     * @var int
     */
    public $chunkSize;

    /**
     * @var string
     */
    public $chunkToken;

    /**
     * @var string
     */
    public $chunkType;

    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $contentSource;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var string
     */
    public $fileName;

    /**
     * @var location
     */
    public $location;

    /**
     * @var string
     */
    public $mediaToken;

    /**
     * @var string
     */
    public $sourceLocation;

    /**
     * @var string
     */
    public $titlePath;

    /**
     * @var string
     */
    public $updatedAt;
    protected $_name = [
        'assetId' => 'assetId',
        'chunkSeq' => 'chunkSeq',
        'chunkSize' => 'chunkSize',
        'chunkToken' => 'chunkToken',
        'chunkType' => 'chunkType',
        'content' => 'content',
        'contentSource' => 'contentSource',
        'createdAt' => 'createdAt',
        'enabled' => 'enabled',
        'fileName' => 'fileName',
        'location' => 'location',
        'mediaToken' => 'mediaToken',
        'sourceLocation' => 'sourceLocation',
        'titlePath' => 'titlePath',
        'updatedAt' => 'updatedAt',
    ];

    public function validate()
    {
        if (null !== $this->location) {
            $this->location->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assetId) {
            $res['assetId'] = $this->assetId;
        }

        if (null !== $this->chunkSeq) {
            $res['chunkSeq'] = $this->chunkSeq;
        }

        if (null !== $this->chunkSize) {
            $res['chunkSize'] = $this->chunkSize;
        }

        if (null !== $this->chunkToken) {
            $res['chunkToken'] = $this->chunkToken;
        }

        if (null !== $this->chunkType) {
            $res['chunkType'] = $this->chunkType;
        }

        if (null !== $this->content) {
            $res['content'] = $this->content;
        }

        if (null !== $this->contentSource) {
            $res['contentSource'] = $this->contentSource;
        }

        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->enabled) {
            $res['enabled'] = $this->enabled;
        }

        if (null !== $this->fileName) {
            $res['fileName'] = $this->fileName;
        }

        if (null !== $this->location) {
            $res['location'] = null !== $this->location ? $this->location->toArray($noStream) : $this->location;
        }

        if (null !== $this->mediaToken) {
            $res['mediaToken'] = $this->mediaToken;
        }

        if (null !== $this->sourceLocation) {
            $res['sourceLocation'] = $this->sourceLocation;
        }

        if (null !== $this->titlePath) {
            $res['titlePath'] = $this->titlePath;
        }

        if (null !== $this->updatedAt) {
            $res['updatedAt'] = $this->updatedAt;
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

        if (isset($map['chunkSeq'])) {
            $model->chunkSeq = $map['chunkSeq'];
        }

        if (isset($map['chunkSize'])) {
            $model->chunkSize = $map['chunkSize'];
        }

        if (isset($map['chunkToken'])) {
            $model->chunkToken = $map['chunkToken'];
        }

        if (isset($map['chunkType'])) {
            $model->chunkType = $map['chunkType'];
        }

        if (isset($map['content'])) {
            $model->content = $map['content'];
        }

        if (isset($map['contentSource'])) {
            $model->contentSource = $map['contentSource'];
        }

        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['enabled'])) {
            $model->enabled = $map['enabled'];
        }

        if (isset($map['fileName'])) {
            $model->fileName = $map['fileName'];
        }

        if (isset($map['location'])) {
            $model->location = location::fromMap($map['location']);
        }

        if (isset($map['mediaToken'])) {
            $model->mediaToken = $map['mediaToken'];
        }

        if (isset($map['sourceLocation'])) {
            $model->sourceLocation = $map['sourceLocation'];
        }

        if (isset($map['titlePath'])) {
            $model->titlePath = $map['titlePath'];
        }

        if (isset($map['updatedAt'])) {
            $model->updatedAt = $map['updatedAt'];
        }

        return $model;
    }
}
