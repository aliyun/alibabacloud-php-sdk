<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudauthintl\V20220809\Models;

use AlibabaCloud\Dara\Model;
use GuzzleHttp\Psr7\Stream;

class EkycMinVerifyAdvanceRequest extends Model
{
    /**
     * @var string
     */
    public $authorizationTime;

    /**
     * @var string
     */
    public $authorize;

    /**
     * @var string
     */
    public $docType;

    /**
     * @var string
     */
    public $email;

    /**
     * @var string
     */
    public $faceAttributeCheck;

    /**
     * @var string
     */
    public $facePicture;

    /**
     * @var Stream
     */
    public $facePictureFileObject;

    /**
     * @var string
     */
    public $facePictureUrl;

    /**
     * @var string
     */
    public $faceQualityCheck;

    /**
     * @var string
     */
    public $idOcrPicture;

    /**
     * @var Stream
     */
    public $idOcrPictureFileObject;

    /**
     * @var string
     */
    public $idOcrPictureUrl;

    /**
     * @var string
     */
    public $idSpoof;

    /**
     * @var string
     */
    public $idThreshold;

    /**
     * @var string
     */
    public $merchantUserId;

    /**
     * @var string
     */
    public $mobile;

    /**
     * @var string
     */
    public $ocrValueStandard;
    protected $_name = [
        'authorizationTime' => 'AuthorizationTime',
        'authorize' => 'Authorize',
        'docType' => 'DocType',
        'email' => 'Email',
        'faceAttributeCheck' => 'FaceAttributeCheck',
        'facePicture' => 'FacePicture',
        'facePictureFileObject' => 'FacePictureFile',
        'facePictureUrl' => 'FacePictureUrl',
        'faceQualityCheck' => 'FaceQualityCheck',
        'idOcrPicture' => 'IdOcrPicture',
        'idOcrPictureFileObject' => 'IdOcrPictureFile',
        'idOcrPictureUrl' => 'IdOcrPictureUrl',
        'idSpoof' => 'IdSpoof',
        'idThreshold' => 'IdThreshold',
        'merchantUserId' => 'MerchantUserId',
        'mobile' => 'Mobile',
        'ocrValueStandard' => 'OcrValueStandard',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->authorizationTime) {
            $res['AuthorizationTime'] = $this->authorizationTime;
        }

        if (null !== $this->authorize) {
            $res['Authorize'] = $this->authorize;
        }

        if (null !== $this->docType) {
            $res['DocType'] = $this->docType;
        }

        if (null !== $this->email) {
            $res['Email'] = $this->email;
        }

        if (null !== $this->faceAttributeCheck) {
            $res['FaceAttributeCheck'] = $this->faceAttributeCheck;
        }

        if (null !== $this->facePicture) {
            $res['FacePicture'] = $this->facePicture;
        }

        if (null !== $this->facePictureFileObject) {
            $res['FacePictureFile'] = $this->facePictureFileObject;
        }

        if (null !== $this->facePictureUrl) {
            $res['FacePictureUrl'] = $this->facePictureUrl;
        }

        if (null !== $this->faceQualityCheck) {
            $res['FaceQualityCheck'] = $this->faceQualityCheck;
        }

        if (null !== $this->idOcrPicture) {
            $res['IdOcrPicture'] = $this->idOcrPicture;
        }

        if (null !== $this->idOcrPictureFileObject) {
            $res['IdOcrPictureFile'] = $this->idOcrPictureFileObject;
        }

        if (null !== $this->idOcrPictureUrl) {
            $res['IdOcrPictureUrl'] = $this->idOcrPictureUrl;
        }

        if (null !== $this->idSpoof) {
            $res['IdSpoof'] = $this->idSpoof;
        }

        if (null !== $this->idThreshold) {
            $res['IdThreshold'] = $this->idThreshold;
        }

        if (null !== $this->merchantUserId) {
            $res['MerchantUserId'] = $this->merchantUserId;
        }

        if (null !== $this->mobile) {
            $res['Mobile'] = $this->mobile;
        }

        if (null !== $this->ocrValueStandard) {
            $res['OcrValueStandard'] = $this->ocrValueStandard;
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
        if (isset($map['AuthorizationTime'])) {
            $model->authorizationTime = $map['AuthorizationTime'];
        }

        if (isset($map['Authorize'])) {
            $model->authorize = $map['Authorize'];
        }

        if (isset($map['DocType'])) {
            $model->docType = $map['DocType'];
        }

        if (isset($map['Email'])) {
            $model->email = $map['Email'];
        }

        if (isset($map['FaceAttributeCheck'])) {
            $model->faceAttributeCheck = $map['FaceAttributeCheck'];
        }

        if (isset($map['FacePicture'])) {
            $model->facePicture = $map['FacePicture'];
        }

        if (isset($map['FacePictureFile'])) {
            $model->facePictureFileObject = $map['FacePictureFile'];
        }

        if (isset($map['FacePictureUrl'])) {
            $model->facePictureUrl = $map['FacePictureUrl'];
        }

        if (isset($map['FaceQualityCheck'])) {
            $model->faceQualityCheck = $map['FaceQualityCheck'];
        }

        if (isset($map['IdOcrPicture'])) {
            $model->idOcrPicture = $map['IdOcrPicture'];
        }

        if (isset($map['IdOcrPictureFile'])) {
            $model->idOcrPictureFileObject = $map['IdOcrPictureFile'];
        }

        if (isset($map['IdOcrPictureUrl'])) {
            $model->idOcrPictureUrl = $map['IdOcrPictureUrl'];
        }

        if (isset($map['IdSpoof'])) {
            $model->idSpoof = $map['IdSpoof'];
        }

        if (isset($map['IdThreshold'])) {
            $model->idThreshold = $map['IdThreshold'];
        }

        if (isset($map['MerchantUserId'])) {
            $model->merchantUserId = $map['MerchantUserId'];
        }

        if (isset($map['Mobile'])) {
            $model->mobile = $map['Mobile'];
        }

        if (isset($map['OcrValueStandard'])) {
            $model->ocrValueStandard = $map['OcrValueStandard'];
        }

        return $model;
    }
}
