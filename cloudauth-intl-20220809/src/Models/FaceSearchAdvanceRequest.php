<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudauthintl\V20220809\Models;

use AlibabaCloud\Dara\Model;
use GuzzleHttp\Psr7\Stream;

class FaceSearchAdvanceRequest extends Model
{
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
    public $merchantUserId;

    /**
     * @var string
     */
    public $returnFaces;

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
    protected $_name = [
        'faceGroupCodes' => 'FaceGroupCodes',
        'faceQualityCheck' => 'FaceQualityCheck',
        'merchantUserId' => 'MerchantUserId',
        'returnFaces' => 'ReturnFaces',
        'sourceFacePicture' => 'SourceFacePicture',
        'sourceFacePictureFileObject' => 'SourceFacePictureFile',
        'sourceFacePictureUrl' => 'SourceFacePictureUrl',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->faceGroupCodes) {
            $res['FaceGroupCodes'] = $this->faceGroupCodes;
        }

        if (null !== $this->faceQualityCheck) {
            $res['FaceQualityCheck'] = $this->faceQualityCheck;
        }

        if (null !== $this->merchantUserId) {
            $res['MerchantUserId'] = $this->merchantUserId;
        }

        if (null !== $this->returnFaces) {
            $res['ReturnFaces'] = $this->returnFaces;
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

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['FaceGroupCodes'])) {
            $model->faceGroupCodes = $map['FaceGroupCodes'];
        }

        if (isset($map['FaceQualityCheck'])) {
            $model->faceQualityCheck = $map['FaceQualityCheck'];
        }

        if (isset($map['MerchantUserId'])) {
            $model->merchantUserId = $map['MerchantUserId'];
        }

        if (isset($map['ReturnFaces'])) {
            $model->returnFaces = $map['ReturnFaces'];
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

        return $model;
    }
}
