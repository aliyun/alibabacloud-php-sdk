<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models;

use AlibabaCloud\Dara\Model;

class GetMediaRequest extends Model
{
    /**
     * @var int
     */
    public $authTimeout;

    /**
     * @var string
     */
    public $bizConfig;

    /**
     * @var string
     */
    public $inputURL;

    /**
     * @var bool
     */
    public $isPublicAsset;

    /**
     * @var string
     */
    public $mediaId;

    /**
     * @var string
     */
    public $projectId;

    /**
     * @var string
     */
    public $referenceId;
    protected $_name = [
        'authTimeout' => 'AuthTimeout',
        'bizConfig' => 'BizConfig',
        'inputURL' => 'InputURL',
        'isPublicAsset' => 'IsPublicAsset',
        'mediaId' => 'MediaId',
        'projectId' => 'ProjectId',
        'referenceId' => 'ReferenceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->authTimeout) {
            $res['AuthTimeout'] = $this->authTimeout;
        }

        if (null !== $this->bizConfig) {
            $res['BizConfig'] = $this->bizConfig;
        }

        if (null !== $this->inputURL) {
            $res['InputURL'] = $this->inputURL;
        }

        if (null !== $this->isPublicAsset) {
            $res['IsPublicAsset'] = $this->isPublicAsset;
        }

        if (null !== $this->mediaId) {
            $res['MediaId'] = $this->mediaId;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->referenceId) {
            $res['ReferenceId'] = $this->referenceId;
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
        if (isset($map['AuthTimeout'])) {
            $model->authTimeout = $map['AuthTimeout'];
        }

        if (isset($map['BizConfig'])) {
            $model->bizConfig = $map['BizConfig'];
        }

        if (isset($map['InputURL'])) {
            $model->inputURL = $map['InputURL'];
        }

        if (isset($map['IsPublicAsset'])) {
            $model->isPublicAsset = $map['IsPublicAsset'];
        }

        if (isset($map['MediaId'])) {
            $model->mediaId = $map['MediaId'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['ReferenceId'])) {
            $model->referenceId = $map['ReferenceId'];
        }

        return $model;
    }
}
