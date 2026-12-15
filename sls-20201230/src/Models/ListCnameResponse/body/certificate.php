<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models\ListCnameResponse\body;

use AlibabaCloud\Dara\Model;

class certificate extends Model
{
    /**
     * @var string
     */
    public $type;

    /**
     * @var string
     */
    public $certIdentifier;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $creationDate;

    /**
     * @var string
     */
    public $fingerprint;

    /**
     * @var string
     */
    public $validStartDate;

    /**
     * @var string
     */
    public $validEndDate;
    protected $_name = [
        'type' => 'type',
        'certIdentifier' => 'certIdentifier',
        'status' => 'status',
        'creationDate' => 'creationDate',
        'fingerprint' => 'fingerprint',
        'validStartDate' => 'validStartDate',
        'validEndDate' => 'validEndDate',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->type) {
            $res['type'] = $this->type;
        }

        if (null !== $this->certIdentifier) {
            $res['certIdentifier'] = $this->certIdentifier;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->creationDate) {
            $res['creationDate'] = $this->creationDate;
        }

        if (null !== $this->fingerprint) {
            $res['fingerprint'] = $this->fingerprint;
        }

        if (null !== $this->validStartDate) {
            $res['validStartDate'] = $this->validStartDate;
        }

        if (null !== $this->validEndDate) {
            $res['validEndDate'] = $this->validEndDate;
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
        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        if (isset($map['certIdentifier'])) {
            $model->certIdentifier = $map['certIdentifier'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['creationDate'])) {
            $model->creationDate = $map['creationDate'];
        }

        if (isset($map['fingerprint'])) {
            $model->fingerprint = $map['fingerprint'];
        }

        if (isset($map['validStartDate'])) {
            $model->validStartDate = $map['validStartDate'];
        }

        if (isset($map['validEndDate'])) {
            $model->validEndDate = $map['validEndDate'];
        }

        return $model;
    }
}
