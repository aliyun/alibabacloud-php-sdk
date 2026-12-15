<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models\PutCnameRequest;

use AlibabaCloud\Dara\Model;

class certificateConfiguration extends Model
{
    /**
     * @var string
     */
    public $certIdentifier;

    /**
     * @var bool
     */
    public $deleteCertificate;

    /**
     * @var string
     */
    public $privateKey;

    /**
     * @var string
     */
    public $publicKey;
    protected $_name = [
        'certIdentifier' => 'certIdentifier',
        'deleteCertificate' => 'deleteCertificate',
        'privateKey' => 'privateKey',
        'publicKey' => 'publicKey',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->certIdentifier) {
            $res['certIdentifier'] = $this->certIdentifier;
        }

        if (null !== $this->deleteCertificate) {
            $res['deleteCertificate'] = $this->deleteCertificate;
        }

        if (null !== $this->privateKey) {
            $res['privateKey'] = $this->privateKey;
        }

        if (null !== $this->publicKey) {
            $res['publicKey'] = $this->publicKey;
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
        if (isset($map['certIdentifier'])) {
            $model->certIdentifier = $map['certIdentifier'];
        }

        if (isset($map['deleteCertificate'])) {
            $model->deleteCertificate = $map['deleteCertificate'];
        }

        if (isset($map['privateKey'])) {
            $model->privateKey = $map['privateKey'];
        }

        if (isset($map['publicKey'])) {
            $model->publicKey = $map['publicKey'];
        }

        return $model;
    }
}
