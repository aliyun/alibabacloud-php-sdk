<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudauthintl\V20220809\Models;

use AlibabaCloud\Dara\Model;
use GuzzleHttp\Psr7\Stream;

class FaceVerifyIntlAdvanceRequest extends Model
{
    /**
     * @var string
     */
    public $autoRegistration;

    /**
     * @var string
     */
    public $faceAttributeCheck;

    /**
     * @var string
     */
    public $faceGroupCodes;

    /**
     * @var string
     */
    public $faceQualityCheck;

    /**
     * @var string
     */
    public $faceRegisterGroupCode;

    /**
     * @var string
     */
    public $merchantBizId;

    /**
     * @var string
     */
    public $merchantUserId;

    /**
     * @var string
     */
    public $productCode;

    /**
     * @var string
     */
    public $returnFaces;

    /**
     * @var string
     */
    public $sceneId;

    /**
     * @var string
     */
    public $sourceFacePicture;

    /**
     * @var Stream
     */
    public $sourceFacePictureFileObject;

    /**
     * @var string
     */
    public $sourceFacePictureUrl;

    /**
     * @var string
     */
    public $targetFacePicture;

    /**
     * @var Stream
     */
    public $targetFacePictureFileObject;

    /**
     * @var string
     */
    public $targetFacePictureUrl;

    /**
     * @var string
     */
    public $updateFaceIfUserExists;

    /**
     * @var string
     */
    public $verifyModel;
    protected $_name = [
        'autoRegistration' => 'AutoRegistration',
        'faceAttributeCheck' => 'FaceAttributeCheck',
        'faceGroupCodes' => 'FaceGroupCodes',
        'faceQualityCheck' => 'FaceQualityCheck',
        'faceRegisterGroupCode' => 'FaceRegisterGroupCode',
        'merchantBizId' => 'MerchantBizId',
        'merchantUserId' => 'MerchantUserId',
        'productCode' => 'ProductCode',
        'returnFaces' => 'ReturnFaces',
        'sceneId' => 'SceneId',
        'sourceFacePicture' => 'SourceFacePicture',
        'sourceFacePictureFileObject' => 'SourceFacePictureFile',
        'sourceFacePictureUrl' => 'SourceFacePictureUrl',
        'targetFacePicture' => 'TargetFacePicture',
        'targetFacePictureFileObject' => 'TargetFacePictureFile',
        'targetFacePictureUrl' => 'TargetFacePictureUrl',
        'updateFaceIfUserExists' => 'UpdateFaceIfUserExists',
        'verifyModel' => 'VerifyModel',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->autoRegistration) {
            $res['AutoRegistration'] = $this->autoRegistration;
        }

        if (null !== $this->faceAttributeCheck) {
            $res['FaceAttributeCheck'] = $this->faceAttributeCheck;
        }

        if (null !== $this->faceGroupCodes) {
            $res['FaceGroupCodes'] = $this->faceGroupCodes;
        }

        if (null !== $this->faceQualityCheck) {
            $res['FaceQualityCheck'] = $this->faceQualityCheck;
        }

        if (null !== $this->faceRegisterGroupCode) {
            $res['FaceRegisterGroupCode'] = $this->faceRegisterGroupCode;
        }

        if (null !== $this->merchantBizId) {
            $res['MerchantBizId'] = $this->merchantBizId;
        }

        if (null !== $this->merchantUserId) {
            $res['MerchantUserId'] = $this->merchantUserId;
        }

        if (null !== $this->productCode) {
            $res['ProductCode'] = $this->productCode;
        }

        if (null !== $this->returnFaces) {
            $res['ReturnFaces'] = $this->returnFaces;
        }

        if (null !== $this->sceneId) {
            $res['SceneId'] = $this->sceneId;
        }

        if (null !== $this->sourceFacePicture) {
            $res['SourceFacePicture'] = $this->sourceFacePicture;
        }

        if (null !== $this->sourceFacePictureFileObject) {
            $res['SourceFacePictureFile'] = $this->sourceFacePictureFileObject;
        }

        if (null !== $this->sourceFacePictureUrl) {
            $res['SourceFacePictureUrl'] = $this->sourceFacePictureUrl;
        }

        if (null !== $this->targetFacePicture) {
            $res['TargetFacePicture'] = $this->targetFacePicture;
        }

        if (null !== $this->targetFacePictureFileObject) {
            $res['TargetFacePictureFile'] = $this->targetFacePictureFileObject;
        }

        if (null !== $this->targetFacePictureUrl) {
            $res['TargetFacePictureUrl'] = $this->targetFacePictureUrl;
        }

        if (null !== $this->updateFaceIfUserExists) {
            $res['UpdateFaceIfUserExists'] = $this->updateFaceIfUserExists;
        }

        if (null !== $this->verifyModel) {
            $res['VerifyModel'] = $this->verifyModel;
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
        if (isset($map['AutoRegistration'])) {
            $model->autoRegistration = $map['AutoRegistration'];
        }

        if (isset($map['FaceAttributeCheck'])) {
            $model->faceAttributeCheck = $map['FaceAttributeCheck'];
        }

        if (isset($map['FaceGroupCodes'])) {
            $model->faceGroupCodes = $map['FaceGroupCodes'];
        }

        if (isset($map['FaceQualityCheck'])) {
            $model->faceQualityCheck = $map['FaceQualityCheck'];
        }

        if (isset($map['FaceRegisterGroupCode'])) {
            $model->faceRegisterGroupCode = $map['FaceRegisterGroupCode'];
        }

        if (isset($map['MerchantBizId'])) {
            $model->merchantBizId = $map['MerchantBizId'];
        }

        if (isset($map['MerchantUserId'])) {
            $model->merchantUserId = $map['MerchantUserId'];
        }

        if (isset($map['ProductCode'])) {
            $model->productCode = $map['ProductCode'];
        }

        if (isset($map['ReturnFaces'])) {
            $model->returnFaces = $map['ReturnFaces'];
        }

        if (isset($map['SceneId'])) {
            $model->sceneId = $map['SceneId'];
        }

        if (isset($map['SourceFacePicture'])) {
            $model->sourceFacePicture = $map['SourceFacePicture'];
        }

        if (isset($map['SourceFacePictureFile'])) {
            $model->sourceFacePictureFileObject = $map['SourceFacePictureFile'];
        }

        if (isset($map['SourceFacePictureUrl'])) {
            $model->sourceFacePictureUrl = $map['SourceFacePictureUrl'];
        }

        if (isset($map['TargetFacePicture'])) {
            $model->targetFacePicture = $map['TargetFacePicture'];
        }

        if (isset($map['TargetFacePictureFile'])) {
            $model->targetFacePictureFileObject = $map['TargetFacePictureFile'];
        }

        if (isset($map['TargetFacePictureUrl'])) {
            $model->targetFacePictureUrl = $map['TargetFacePictureUrl'];
        }

        if (isset($map['UpdateFaceIfUserExists'])) {
            $model->updateFaceIfUserExists = $map['UpdateFaceIfUserExists'];
        }

        if (isset($map['VerifyModel'])) {
            $model->verifyModel = $map['VerifyModel'];
        }

        return $model;
    }
}
