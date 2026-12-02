<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class CreateProtectionGroupRequest extends Model
{
    /**
     * @var string
     */
    public $drStorageSetId;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $primaryInfrastructureId;

    /**
     * @var string
     */
    public $primaryZoneId;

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

    /**
     * @var string
     */
    public $secondaryInfrastructureId;

    /**
     * @var string
     */
    public $secondaryZoneId;

    /**
     * @var string
     */
    public $sitePairId;
    protected $_name = [
        'drStorageSetId' => 'DrStorageSetId',
        'name' => 'Name',
        'primaryInfrastructureId' => 'PrimaryInfrastructureId',
        'primaryZoneId' => 'PrimaryZoneId',
        'productStorageSetId' => 'ProductStorageSetId',
        'replicaBandwidth' => 'ReplicaBandwidth',
        'rpo' => 'Rpo',
        'secondaryInfrastructureId' => 'SecondaryInfrastructureId',
        'secondaryZoneId' => 'SecondaryZoneId',
        'sitePairId' => 'SitePairId',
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

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->primaryInfrastructureId) {
            $res['PrimaryInfrastructureId'] = $this->primaryInfrastructureId;
        }

        if (null !== $this->primaryZoneId) {
            $res['PrimaryZoneId'] = $this->primaryZoneId;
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

        if (null !== $this->secondaryInfrastructureId) {
            $res['SecondaryInfrastructureId'] = $this->secondaryInfrastructureId;
        }

        if (null !== $this->secondaryZoneId) {
            $res['SecondaryZoneId'] = $this->secondaryZoneId;
        }

        if (null !== $this->sitePairId) {
            $res['SitePairId'] = $this->sitePairId;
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

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['PrimaryInfrastructureId'])) {
            $model->primaryInfrastructureId = $map['PrimaryInfrastructureId'];
        }

        if (isset($map['PrimaryZoneId'])) {
            $model->primaryZoneId = $map['PrimaryZoneId'];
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

        if (isset($map['SecondaryInfrastructureId'])) {
            $model->secondaryInfrastructureId = $map['SecondaryInfrastructureId'];
        }

        if (isset($map['SecondaryZoneId'])) {
            $model->secondaryZoneId = $map['SecondaryZoneId'];
        }

        if (isset($map['SitePairId'])) {
            $model->sitePairId = $map['SitePairId'];
        }

        return $model;
    }
}
