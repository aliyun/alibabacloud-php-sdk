<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class UpdateProtectionGroupRequest extends Model
{
    /**
     * @var string
     */
    public $drStorageSetId;

    /**
     * @var string
     */
    public $groupId;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $productStorageSetId;

    /**
     * @var int
     */
    public $replicaBandwidth;

    /**
     * @var int
     */
    public $rpo;
    protected $_name = [
        'drStorageSetId' => 'DrStorageSetId',
        'groupId' => 'GroupId',
        'name' => 'Name',
        'productStorageSetId' => 'ProductStorageSetId',
        'replicaBandwidth' => 'ReplicaBandwidth',
        'rpo' => 'Rpo',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->drStorageSetId) {
            $res['DrStorageSetId'] = $this->drStorageSetId;
        }

        if (null !== $this->groupId) {
            $res['GroupId'] = $this->groupId;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->productStorageSetId) {
            $res['ProductStorageSetId'] = $this->productStorageSetId;
        }

        if (null !== $this->replicaBandwidth) {
            $res['ReplicaBandwidth'] = $this->replicaBandwidth;
        }

        if (null !== $this->rpo) {
            $res['Rpo'] = $this->rpo;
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
        if (isset($map['DrStorageSetId'])) {
            $model->drStorageSetId = $map['DrStorageSetId'];
        }

        if (isset($map['GroupId'])) {
            $model->groupId = $map['GroupId'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['ProductStorageSetId'])) {
            $model->productStorageSetId = $map['ProductStorageSetId'];
        }

        if (isset($map['ReplicaBandwidth'])) {
            $model->replicaBandwidth = $map['ReplicaBandwidth'];
        }

        if (isset($map['Rpo'])) {
            $model->rpo = $map['Rpo'];
        }

        return $model;
    }
}
