<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Yike\V20260707\Models;

use AlibabaCloud\Dara\Model;

class BatchGetMediasRequest extends Model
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
     * @var bool
     */
    public $isPublicAsset;

    /**
     * @var string
     */
    public $mediaIds;

    /**
     * @var string
     */
    public $projectId;

    /**
     * @var string
     */
    public $referenceIds;

    /**
     * @var bool
     */
    public $returnDynamicMeta;
    protected $_name = [
        'authTimeout' => 'AuthTimeout',
        'bizConfig' => 'BizConfig',
        'isPublicAsset' => 'IsPublicAsset',
        'mediaIds' => 'MediaIds',
        'projectId' => 'ProjectId',
        'referenceIds' => 'ReferenceIds',
        'returnDynamicMeta' => 'ReturnDynamicMeta',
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

        if (null !== $this->isPublicAsset) {
            $res['IsPublicAsset'] = $this->isPublicAsset;
        }

        if (null !== $this->mediaIds) {
            $res['MediaIds'] = $this->mediaIds;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->referenceIds) {
            $res['ReferenceIds'] = $this->referenceIds;
        }

        if (null !== $this->returnDynamicMeta) {
            $res['ReturnDynamicMeta'] = $this->returnDynamicMeta;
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

        if (isset($map['IsPublicAsset'])) {
            $model->isPublicAsset = $map['IsPublicAsset'];
        }

        if (isset($map['MediaIds'])) {
            $model->mediaIds = $map['MediaIds'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['ReferenceIds'])) {
            $model->referenceIds = $map['ReferenceIds'];
        }

        if (isset($map['ReturnDynamicMeta'])) {
            $model->returnDynamicMeta = $map['ReturnDynamicMeta'];
        }

        return $model;
    }
}
