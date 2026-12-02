<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cas\V20200407\Models;

use AlibabaCloud\Dara\Model;

class UploadUserCertificateResponseBody extends Model
{
    /**
     * @var int
     */
    public $certId;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $resourceId;

    /**
     * @var int
     */
    public $uploadInstanceId;

    /**
     * @var string
     */
    public $uploadInstanceInstanceId;
    protected $_name = [
        'certId' => 'CertId',
        'requestId' => 'RequestId',
        'resourceId' => 'ResourceId',
        'uploadInstanceId' => 'UploadInstanceId',
        'uploadInstanceInstanceId' => 'UploadInstanceInstanceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->certId) {
            $res['CertId'] = $this->certId;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->resourceId) {
            $res['ResourceId'] = $this->resourceId;
        }

        if (null !== $this->uploadInstanceId) {
            $res['UploadInstanceId'] = $this->uploadInstanceId;
        }

        if (null !== $this->uploadInstanceInstanceId) {
            $res['UploadInstanceInstanceId'] = $this->uploadInstanceInstanceId;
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
        if (isset($map['CertId'])) {
            $model->certId = $map['CertId'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['ResourceId'])) {
            $model->resourceId = $map['ResourceId'];
        }

        if (isset($map['UploadInstanceId'])) {
            $model->uploadInstanceId = $map['UploadInstanceId'];
        }

        if (isset($map['UploadInstanceInstanceId'])) {
            $model->uploadInstanceInstanceId = $map['UploadInstanceInstanceId'];
        }

        return $model;
    }
}
