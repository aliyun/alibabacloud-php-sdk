<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\SearchKnowledgeBaseResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\SearchKnowledgeBaseResponseBody\data\chunks\location;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\SearchKnowledgeBaseResponseBody\data\chunks\scores;

class chunks extends Model
{
    /**
     * @var string
     */
    public $assetId;

    /**
     * @var string
     */
    public $assetName;

    /**
     * @var int
     */
    public $chunkSeq;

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
    public $contentType;

    /**
     * @var string
     */
    public $expiresAt;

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
    public $mediaUrl;

    /**
     * @var float
     */
    public $score;

    /**
     * @var scores
     */
    public $scores;

    /**
     * @var string
     */
    public $sourceLocation;

    /**
     * @var string
     */
    public $titlePath;
    protected $_name = [
        'assetId' => 'assetId',
        'assetName' => 'assetName',
        'chunkSeq' => 'chunkSeq',
        'chunkToken' => 'chunkToken',
        'chunkType' => 'chunkType',
        'content' => 'content',
        'contentSource' => 'contentSource',
        'contentType' => 'contentType',
        'expiresAt' => 'expiresAt',
        'fileName' => 'fileName',
        'location' => 'location',
        'mediaToken' => 'mediaToken',
        'mediaUrl' => 'mediaUrl',
        'score' => 'score',
        'scores' => 'scores',
        'sourceLocation' => 'sourceLocation',
        'titlePath' => 'titlePath',
    ];

    public function validate()
    {
        if (null !== $this->location) {
            $this->location->validate();
        }
        if (null !== $this->scores) {
            $this->scores->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assetId) {
            $res['assetId'] = $this->assetId;
        }

        if (null !== $this->assetName) {
            $res['assetName'] = $this->assetName;
        }

        if (null !== $this->chunkSeq) {
            $res['chunkSeq'] = $this->chunkSeq;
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

        if (null !== $this->contentType) {
            $res['contentType'] = $this->contentType;
        }

        if (null !== $this->expiresAt) {
            $res['expiresAt'] = $this->expiresAt;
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

        if (null !== $this->mediaUrl) {
            $res['mediaUrl'] = $this->mediaUrl;
        }

        if (null !== $this->score) {
            $res['score'] = $this->score;
        }

        if (null !== $this->scores) {
            $res['scores'] = null !== $this->scores ? $this->scores->toArray($noStream) : $this->scores;
        }

        if (null !== $this->sourceLocation) {
            $res['sourceLocation'] = $this->sourceLocation;
        }

        if (null !== $this->titlePath) {
            $res['titlePath'] = $this->titlePath;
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

        if (isset($map['assetName'])) {
            $model->assetName = $map['assetName'];
        }

        if (isset($map['chunkSeq'])) {
            $model->chunkSeq = $map['chunkSeq'];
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

        if (isset($map['contentType'])) {
            $model->contentType = $map['contentType'];
        }

        if (isset($map['expiresAt'])) {
            $model->expiresAt = $map['expiresAt'];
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

        if (isset($map['mediaUrl'])) {
            $model->mediaUrl = $map['mediaUrl'];
        }

        if (isset($map['score'])) {
            $model->score = $map['score'];
        }

        if (isset($map['scores'])) {
            $model->scores = scores::fromMap($map['scores']);
        }

        if (isset($map['sourceLocation'])) {
            $model->sourceLocation = $map['sourceLocation'];
        }

        if (isset($map['titlePath'])) {
            $model->titlePath = $map['titlePath'];
        }

        return $model;
    }
}
