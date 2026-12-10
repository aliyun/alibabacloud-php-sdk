<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\StartSessionRunRequest\resources;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\StartSessionRunRequest\resources\testObjectRefs\selection;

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

    /**
     * @var selection
     */
    public $selection;
    protected $_name = [
        'digest' => 'Digest',
        'id' => 'Id',
        'objectType' => 'ObjectType',
        'refType' => 'RefType',
        'revision' => 'Revision',
        'selection' => 'Selection',
    ];

    public function validate()
    {
        if (null !== $this->selection) {
            $this->selection->validate();
        }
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

        if (null !== $this->selection) {
            $res['Selection'] = null !== $this->selection ? $this->selection->toArray($noStream) : $this->selection;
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

        if (isset($map['Selection'])) {
            $model->selection = selection::fromMap($map['Selection']);
        }

        return $model;
    }
}
