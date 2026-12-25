<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20190101\Models\CreateUserCloudAccessResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $cloudAccessDesc;

    /**
     * @var string
     */
    public $cloudAccessId;

    /**
     * @var string
     */
    public $cloudAccessKeyIdDigest;

    /**
     * @var string
     */
    public $cloudAccessSecretDigest;

    /**
     * @var string
     */
    public $cloudType;

    /**
     * @var string
     */
    public $cloudUserId;

    /**
     * @var string
     */
    public $kmsKeyRegion;

    /**
     * @var string
     */
    public $kmsMainKeyId;
    protected $_name = [
        'cloudAccessDesc' => 'CloudAccessDesc',
        'cloudAccessId' => 'CloudAccessId',
        'cloudAccessKeyIdDigest' => 'CloudAccessKeyIdDigest',
        'cloudAccessSecretDigest' => 'CloudAccessSecretDigest',
        'cloudType' => 'CloudType',
        'cloudUserId' => 'CloudUserId',
        'kmsKeyRegion' => 'KmsKeyRegion',
        'kmsMainKeyId' => 'KmsMainKeyId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cloudAccessDesc) {
            $res['CloudAccessDesc'] = $this->cloudAccessDesc;
        }

        if (null !== $this->cloudAccessId) {
            $res['CloudAccessId'] = $this->cloudAccessId;
        }

        if (null !== $this->cloudAccessKeyIdDigest) {
            $res['CloudAccessKeyIdDigest'] = $this->cloudAccessKeyIdDigest;
        }

        if (null !== $this->cloudAccessSecretDigest) {
            $res['CloudAccessSecretDigest'] = $this->cloudAccessSecretDigest;
        }

        if (null !== $this->cloudType) {
            $res['CloudType'] = $this->cloudType;
        }

        if (null !== $this->cloudUserId) {
            $res['CloudUserId'] = $this->cloudUserId;
        }

        if (null !== $this->kmsKeyRegion) {
            $res['KmsKeyRegion'] = $this->kmsKeyRegion;
        }

        if (null !== $this->kmsMainKeyId) {
            $res['KmsMainKeyId'] = $this->kmsMainKeyId;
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
        if (isset($map['CloudAccessDesc'])) {
            $model->cloudAccessDesc = $map['CloudAccessDesc'];
        }

        if (isset($map['CloudAccessId'])) {
            $model->cloudAccessId = $map['CloudAccessId'];
        }

        if (isset($map['CloudAccessKeyIdDigest'])) {
            $model->cloudAccessKeyIdDigest = $map['CloudAccessKeyIdDigest'];
        }

        if (isset($map['CloudAccessSecretDigest'])) {
            $model->cloudAccessSecretDigest = $map['CloudAccessSecretDigest'];
        }

        if (isset($map['CloudType'])) {
            $model->cloudType = $map['CloudType'];
        }

        if (isset($map['CloudUserId'])) {
            $model->cloudUserId = $map['CloudUserId'];
        }

        if (isset($map['KmsKeyRegion'])) {
            $model->kmsKeyRegion = $map['KmsKeyRegion'];
        }

        if (isset($map['KmsMainKeyId'])) {
            $model->kmsMainKeyId = $map['KmsMainKeyId'];
        }

        return $model;
    }
}
