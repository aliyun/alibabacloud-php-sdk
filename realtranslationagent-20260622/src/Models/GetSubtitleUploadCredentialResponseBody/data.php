<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RealTranslationAgent\V20260622\Models\GetSubtitleUploadCredentialResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $dir;

    /**
     * @var int
     */
    public $expireTime;

    /**
     * @var string
     */
    public $host;

    /**
     * @var string
     */
    public $objectKey;

    /**
     * @var string
     */
    public $ossCredential;

    /**
     * @var string
     */
    public $ossDate;

    /**
     * @var string
     */
    public $ossSignatureVersion;

    /**
     * @var string
     */
    public $policy;

    /**
     * @var string
     */
    public $securityToken;

    /**
     * @var string
     */
    public $signature;
    protected $_name = [
        'dir' => 'Dir',
        'expireTime' => 'ExpireTime',
        'host' => 'Host',
        'objectKey' => 'ObjectKey',
        'ossCredential' => 'OssCredential',
        'ossDate' => 'OssDate',
        'ossSignatureVersion' => 'OssSignatureVersion',
        'policy' => 'Policy',
        'securityToken' => 'SecurityToken',
        'signature' => 'Signature',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dir) {
            $res['Dir'] = $this->dir;
        }

        if (null !== $this->expireTime) {
            $res['ExpireTime'] = $this->expireTime;
        }

        if (null !== $this->host) {
            $res['Host'] = $this->host;
        }

        if (null !== $this->objectKey) {
            $res['ObjectKey'] = $this->objectKey;
        }

        if (null !== $this->ossCredential) {
            $res['OssCredential'] = $this->ossCredential;
        }

        if (null !== $this->ossDate) {
            $res['OssDate'] = $this->ossDate;
        }

        if (null !== $this->ossSignatureVersion) {
            $res['OssSignatureVersion'] = $this->ossSignatureVersion;
        }

        if (null !== $this->policy) {
            $res['Policy'] = $this->policy;
        }

        if (null !== $this->securityToken) {
            $res['SecurityToken'] = $this->securityToken;
        }

        if (null !== $this->signature) {
            $res['Signature'] = $this->signature;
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
        if (isset($map['Dir'])) {
            $model->dir = $map['Dir'];
        }

        if (isset($map['ExpireTime'])) {
            $model->expireTime = $map['ExpireTime'];
        }

        if (isset($map['Host'])) {
            $model->host = $map['Host'];
        }

        if (isset($map['ObjectKey'])) {
            $model->objectKey = $map['ObjectKey'];
        }

        if (isset($map['OssCredential'])) {
            $model->ossCredential = $map['OssCredential'];
        }

        if (isset($map['OssDate'])) {
            $model->ossDate = $map['OssDate'];
        }

        if (isset($map['OssSignatureVersion'])) {
            $model->ossSignatureVersion = $map['OssSignatureVersion'];
        }

        if (isset($map['Policy'])) {
            $model->policy = $map['Policy'];
        }

        if (isset($map['SecurityToken'])) {
            $model->securityToken = $map['SecurityToken'];
        }

        if (isset($map['Signature'])) {
            $model->signature = $map['Signature'];
        }

        return $model;
    }
}
