<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\resourceRefs;

use AlibabaCloud\Dara\Model;

class testObjectRefs extends Model
{
    /**
     * @var string
     */
    public $digest;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $objectType;

    /**
     * @var string
     */
    public $refType;

    /**
     * @var int
     */
    public $revision;
    protected $_name = [
        'digest' => 'Digest',
        'id' => 'Id',
        'objectType' => 'ObjectType',
        'refType' => 'RefType',
        'revision' => 'Revision',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->digest) {
            $res['Digest'] = $this->digest;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->objectType) {
            $res['ObjectType'] = $this->objectType;
        }

        if (null !== $this->refType) {
            $res['RefType'] = $this->refType;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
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
        if (isset($map['Digest'])) {
            $model->digest = $map['Digest'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['ObjectType'])) {
            $model->objectType = $map['ObjectType'];
        }

        if (isset($map['RefType'])) {
            $model->refType = $map['RefType'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        return $model;
    }
}
