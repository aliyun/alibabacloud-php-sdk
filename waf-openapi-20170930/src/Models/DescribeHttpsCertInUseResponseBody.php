<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wafopenapi\V20170930\Models;

use AlibabaCloud\Dara\Model;

class DescribeHttpsCertInUseResponseBody extends Model
{
    /**
     * @var string
     */
    public $certContent;

    /**
     * @var string
     */
    public $certId;

    /**
     * @var string
     */
    public $certKey;

    /**
     * @var string
     */
    public $certName;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'certContent' => 'CertContent',
        'certId' => 'CertId',
        'certKey' => 'CertKey',
        'certName' => 'CertName',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->certContent) {
            $res['CertContent'] = $this->certContent;
        }

        if (null !== $this->certId) {
            $res['CertId'] = $this->certId;
        }

        if (null !== $this->certKey) {
            $res['CertKey'] = $this->certKey;
        }

        if (null !== $this->certName) {
            $res['CertName'] = $this->certName;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['CertContent'])) {
            $model->certContent = $map['CertContent'];
        }

        if (isset($map['CertId'])) {
            $model->certId = $map['CertId'];
        }

        if (isset($map['CertKey'])) {
            $model->certKey = $map['CertKey'];
        }

        if (isset($map['CertName'])) {
            $model->certName = $map['CertName'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
