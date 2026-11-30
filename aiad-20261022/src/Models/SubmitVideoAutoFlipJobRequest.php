<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aiad\V20261022\Models;

use AlibabaCloud\Dara\Model;

class SubmitVideoAutoFlipJobRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $mediaId;

    /**
     * @var int
     */
    public $outputHeight;

    /**
     * @var int
     */
    public $outputWidth;

    /**
     * @var string
     */
    public $userData;
    protected $_name = [
        'clientToken' => 'ClientToken',
        'mediaId' => 'MediaId',
        'outputHeight' => 'OutputHeight',
        'outputWidth' => 'OutputWidth',
        'userData' => 'UserData',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->mediaId) {
            $res['MediaId'] = $this->mediaId;
        }

        if (null !== $this->outputHeight) {
            $res['OutputHeight'] = $this->outputHeight;
        }

        if (null !== $this->outputWidth) {
            $res['OutputWidth'] = $this->outputWidth;
        }

        if (null !== $this->userData) {
            $res['UserData'] = $this->userData;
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
        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['MediaId'])) {
            $model->mediaId = $map['MediaId'];
        }

        if (isset($map['OutputHeight'])) {
            $model->outputHeight = $map['OutputHeight'];
        }

        if (isset($map['OutputWidth'])) {
            $model->outputWidth = $map['OutputWidth'];
        }

        if (isset($map['UserData'])) {
            $model->userData = $map['UserData'];
        }

        return $model;
    }
}
