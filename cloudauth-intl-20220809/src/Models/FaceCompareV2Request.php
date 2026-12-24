<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudauthintl\V20220809\Models;

use AlibabaCloud\Dara\Model;

class FaceCompareV2Request extends Model
{
    /**
     * @var string
     */
    public $facePictureQualityCheck;

    /**
     * @var string
     */
    public $faceQualityCheck;

    /**
     * @var string
     */
    public $merchantBizId;

    /**
     * @var string
     */
    public $sceneId;

    /**
     * @var string
     */
    public $sourceFacePicture;

    /**
     * @var string
     */
    public $sourceFacePictureFile;

    /**
     * @var string
     */
    public $sourceFacePictureUrl;

    /**
     * @var string
     */
    public $targetFacePicture;

    /**
     * @var string
     */
    public $targetFacePictureFile;

    /**
     * @var string
     */
    public $targetFacePictureUrl;
    protected $_name = [
        'facePictureQualityCheck' => 'FacePictureQualityCheck',
        'faceQualityCheck' => 'FaceQualityCheck',
        'merchantBizId' => 'MerchantBizId',
        'sceneId' => 'SceneId',
        'sourceFacePicture' => 'SourceFacePicture',
        'sourceFacePictureFile' => 'SourceFacePictureFile',
        'sourceFacePictureUrl' => 'SourceFacePictureUrl',
        'targetFacePicture' => 'TargetFacePicture',
        'targetFacePictureFile' => 'TargetFacePictureFile',
        'targetFacePictureUrl' => 'TargetFacePictureUrl',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->facePictureQualityCheck) {
            $res['FacePictureQualityCheck'] = $this->facePictureQualityCheck;
        }

        if (null !== $this->faceQualityCheck) {
            $res['FaceQualityCheck'] = $this->faceQualityCheck;
        }

        if (null !== $this->merchantBizId) {
            $res['MerchantBizId'] = $this->merchantBizId;
        }

        if (null !== $this->sceneId) {
            $res['SceneId'] = $this->sceneId;
        }

        if (null !== $this->sourceFacePicture) {
            $res['SourceFacePicture'] = $this->sourceFacePicture;
        }

        if (null !== $this->sourceFacePictureFile) {
            $res['SourceFacePictureFile'] = $this->sourceFacePictureFile;
        }

        if (null !== $this->sourceFacePictureUrl) {
            $res['SourceFacePictureUrl'] = $this->sourceFacePictureUrl;
        }

        if (null !== $this->targetFacePicture) {
            $res['TargetFacePicture'] = $this->targetFacePicture;
        }

        if (null !== $this->targetFacePictureFile) {
            $res['TargetFacePictureFile'] = $this->targetFacePictureFile;
        }

        if (null !== $this->targetFacePictureUrl) {
            $res['TargetFacePictureUrl'] = $this->targetFacePictureUrl;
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
        if (isset($map['FacePictureQualityCheck'])) {
            $model->facePictureQualityCheck = $map['FacePictureQualityCheck'];
        }

        if (isset($map['FaceQualityCheck'])) {
            $model->faceQualityCheck = $map['FaceQualityCheck'];
        }

        if (isset($map['MerchantBizId'])) {
            $model->merchantBizId = $map['MerchantBizId'];
        }

        if (isset($map['SceneId'])) {
            $model->sceneId = $map['SceneId'];
        }

        if (isset($map['SourceFacePicture'])) {
            $model->sourceFacePicture = $map['SourceFacePicture'];
        }

        if (isset($map['SourceFacePictureFile'])) {
            $model->sourceFacePictureFile = $map['SourceFacePictureFile'];
        }

        if (isset($map['SourceFacePictureUrl'])) {
            $model->sourceFacePictureUrl = $map['SourceFacePictureUrl'];
        }

        if (isset($map['TargetFacePicture'])) {
            $model->targetFacePicture = $map['TargetFacePicture'];
        }

        if (isset($map['TargetFacePictureFile'])) {
            $model->targetFacePictureFile = $map['TargetFacePictureFile'];
        }

        if (isset($map['TargetFacePictureUrl'])) {
            $model->targetFacePictureUrl = $map['TargetFacePictureUrl'];
        }

        return $model;
    }
}
