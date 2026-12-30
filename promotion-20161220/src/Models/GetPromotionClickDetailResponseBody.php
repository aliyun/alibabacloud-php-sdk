<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Promotion\V20161220\Models;

use AlibabaCloud\Dara\Model;

class GetPromotionClickDetailResponseBody extends Model
{
    /**
     * @var int
     */
    public $clickKey;

    /**
     * @var int
     */
    public $clickType;

    /**
     * @var string
     */
    public $clickUrl;

    /**
     * @var string
     */
    public $code;

    /**
     * @var string
     */
    public $eventName;

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $media;

    /**
     * @var string
     */
    public $mediaType;

    /**
     * @var string
     */
    public $msg;

    /**
     * @var string
     */
    public $niche;
    protected $_name = [
        'clickKey' => 'clickKey',
        'clickType' => 'clickType',
        'clickUrl' => 'clickUrl',
        'code' => 'code',
        'eventName' => 'eventName',
        'id' => 'id',
        'media' => 'media',
        'mediaType' => 'mediaType',
        'msg' => 'msg',
        'niche' => 'niche',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clickKey) {
            $res['clickKey'] = $this->clickKey;
        }

        if (null !== $this->clickType) {
            $res['clickType'] = $this->clickType;
        }

        if (null !== $this->clickUrl) {
            $res['clickUrl'] = $this->clickUrl;
        }

        if (null !== $this->code) {
            $res['code'] = $this->code;
        }

        if (null !== $this->eventName) {
            $res['eventName'] = $this->eventName;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->media) {
            $res['media'] = $this->media;
        }

        if (null !== $this->mediaType) {
            $res['mediaType'] = $this->mediaType;
        }

        if (null !== $this->msg) {
            $res['msg'] = $this->msg;
        }

        if (null !== $this->niche) {
            $res['niche'] = $this->niche;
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
        if (isset($map['clickKey'])) {
            $model->clickKey = $map['clickKey'];
        }

        if (isset($map['clickType'])) {
            $model->clickType = $map['clickType'];
        }

        if (isset($map['clickUrl'])) {
            $model->clickUrl = $map['clickUrl'];
        }

        if (isset($map['code'])) {
            $model->code = $map['code'];
        }

        if (isset($map['eventName'])) {
            $model->eventName = $map['eventName'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['media'])) {
            $model->media = $map['media'];
        }

        if (isset($map['mediaType'])) {
            $model->mediaType = $map['mediaType'];
        }

        if (isset($map['msg'])) {
            $model->msg = $map['msg'];
        }

        if (isset($map['niche'])) {
            $model->niche = $map['niche'];
        }

        return $model;
    }
}
