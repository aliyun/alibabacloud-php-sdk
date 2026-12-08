<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models;

use AlibabaCloud\Dara\Model;

class GymAsset extends Model
{
    /**
     * @var string
     */
    public $assetId;

    /**
     * @var bool
     */
    public $available;

    /**
     * @var int
     */
    public $byteSize;

    /**
     * @var bool
     */
    public $canPreview;

    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $digest;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $reason;

    /**
     * @var string
     */
    public $relativePath;

    /**
     * @var bool
     */
    public $selectable;

    /**
     * @var string
     */
    public $targetId;

    /**
     * @var string
     */
    public $version;
    protected $_name = [
        'assetId' => 'assetId',
        'available' => 'available',
        'byteSize' => 'byteSize',
        'canPreview' => 'canPreview',
        'content' => 'content',
        'digest' => 'digest',
        'name' => 'name',
        'reason' => 'reason',
        'relativePath' => 'relativePath',
        'selectable' => 'selectable',
        'targetId' => 'targetId',
        'version' => 'version',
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

        if (null !== $this->available) {
            $res['available'] = $this->available;
        }

        if (null !== $this->byteSize) {
            $res['byteSize'] = $this->byteSize;
        }

        if (null !== $this->canPreview) {
            $res['canPreview'] = $this->canPreview;
        }

        if (null !== $this->content) {
            $res['content'] = $this->content;
        }

        if (null !== $this->digest) {
            $res['digest'] = $this->digest;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->reason) {
            $res['reason'] = $this->reason;
        }

        if (null !== $this->relativePath) {
            $res['relativePath'] = $this->relativePath;
        }

        if (null !== $this->selectable) {
            $res['selectable'] = $this->selectable;
        }

        if (null !== $this->targetId) {
            $res['targetId'] = $this->targetId;
        }

        if (null !== $this->version) {
            $res['version'] = $this->version;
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

        if (isset($map['available'])) {
            $model->available = $map['available'];
        }

        if (isset($map['byteSize'])) {
            $model->byteSize = $map['byteSize'];
        }

        if (isset($map['canPreview'])) {
            $model->canPreview = $map['canPreview'];
        }

        if (isset($map['content'])) {
            $model->content = $map['content'];
        }

        if (isset($map['digest'])) {
            $model->digest = $map['digest'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['reason'])) {
            $model->reason = $map['reason'];
        }

        if (isset($map['relativePath'])) {
            $model->relativePath = $map['relativePath'];
        }

        if (isset($map['selectable'])) {
            $model->selectable = $map['selectable'];
        }

        if (isset($map['targetId'])) {
            $model->targetId = $map['targetId'];
        }

        if (isset($map['version'])) {
            $model->version = $map['version'];
        }

        return $model;
    }
}
