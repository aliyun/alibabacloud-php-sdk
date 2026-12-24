<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudauthintl\V20220809\Models;

use AlibabaCloud\Dara\Model;
use GuzzleHttp\Psr7\Stream;

class FaceLivenessV2AdvanceRequest extends Model
{
    /**
     * @var string
     */
    public $faceAttributeCheck;

    /**
     * @var string
     */
    public $facePictureBase64;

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
    public $sceneId;
    protected $_name = [
        'faceAttributeCheck' => 'FaceAttributeCheck',
        'facePictureBase64' => 'FacePictureBase64',
        'facePictureFileObject' => 'FacePictureFile',
        'facePictureUrl' => 'FacePictureUrl',
        'faceQualityCheck' => 'FaceQualityCheck',
        'merchantBizId' => 'MerchantBizId',
        'merchantUserId' => 'MerchantUserId',
        'productCode' => 'ProductCode',
        'sceneId' => 'SceneId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->faceAttributeCheck) {
            $res['FaceAttributeCheck'] = $this->faceAttributeCheck;
        }

        if (null !== $this->facePictureBase64) {
            $res['FacePictureBase64'] = $this->facePictureBase64;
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

        if (null !== $this->merchantBizId) {
            $res['MerchantBizId'] = $this->merchantBizId;
        }

        if (null !== $this->merchantUserId) {
            $res['MerchantUserId'] = $this->merchantUserId;
        }

        if (null !== $this->productCode) {
            $res['ProductCode'] = $this->productCode;
        }

        if (null !== $this->sceneId) {
            $res['SceneId'] = $this->sceneId;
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
        if (isset($map['FaceAttributeCheck'])) {
            $model->faceAttributeCheck = $map['FaceAttributeCheck'];
        }

        if (isset($map['FacePictureBase64'])) {
            $model->facePictureBase64 = $map['FacePictureBase64'];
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

        if (isset($map['MerchantBizId'])) {
            $model->merchantBizId = $map['MerchantBizId'];
        }

        if (isset($map['MerchantUserId'])) {
            $model->merchantUserId = $map['MerchantUserId'];
        }

        if (isset($map['ProductCode'])) {
            $model->productCode = $map['ProductCode'];
        }

        if (isset($map['SceneId'])) {
            $model->sceneId = $map['SceneId'];
        }

        return $model;
    }
}
