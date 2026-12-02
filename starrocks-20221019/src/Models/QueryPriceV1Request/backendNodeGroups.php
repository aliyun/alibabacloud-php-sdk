<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Starrocks\V20221019\Models\QueryPriceV1Request;

use AlibabaCloud\Dara\Model;

class backendNodeGroups extends Model
{
    /**
     * @var string
     */
    public $cu;

    /**
     * @var int
     */
    public $diskNumber;

    /**
     * @var string
     */
    public $diskType;

    /**
     * @var string
     */
    public $localStorageInstanceType;

    /**
     * @var string
     */
    public $nodeGroupName;

    /**
     * @var int
     */
    public $residentNodeNumber;

    /**
     * @var string
     */
    public $specType;

    /**
     * @var string
     */
    public $storagePerformanceLevel;

    /**
     * @var int
     */
    public $storageSize;

    /**
     * @var int
     */
    public $walDiskNumber;

    /**
     * @var string
     */
    public $walStoragePerformanceLevel;

    /**
     * @var int
     */
    public $walStorageSize;

    /**
     * @var string
     */
    public $warehouseType;
    protected $_name = [
        'cu' => 'cu',
        'diskNumber' => 'diskNumber',
        'diskType' => 'diskType',
        'localStorageInstanceType' => 'localStorageInstanceType',
        'nodeGroupName' => 'nodeGroupName',
        'residentNodeNumber' => 'residentNodeNumber',
        'specType' => 'specType',
        'storagePerformanceLevel' => 'storagePerformanceLevel',
        'storageSize' => 'storageSize',
        'walDiskNumber' => 'walDiskNumber',
        'walStoragePerformanceLevel' => 'walStoragePerformanceLevel',
        'walStorageSize' => 'walStorageSize',
        'warehouseType' => 'warehouseType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cu) {
            $res['cu'] = $this->cu;
        }

        if (null !== $this->diskNumber) {
            $res['diskNumber'] = $this->diskNumber;
        }

        if (null !== $this->diskType) {
            $res['diskType'] = $this->diskType;
        }

        if (null !== $this->localStorageInstanceType) {
            $res['localStorageInstanceType'] = $this->localStorageInstanceType;
        }

        if (null !== $this->nodeGroupName) {
            $res['nodeGroupName'] = $this->nodeGroupName;
        }

        if (null !== $this->residentNodeNumber) {
            $res['residentNodeNumber'] = $this->residentNodeNumber;
        }

        if (null !== $this->specType) {
            $res['specType'] = $this->specType;
        }

        if (null !== $this->storagePerformanceLevel) {
            $res['storagePerformanceLevel'] = $this->storagePerformanceLevel;
        }

        if (null !== $this->storageSize) {
            $res['storageSize'] = $this->storageSize;
        }

        if (null !== $this->walDiskNumber) {
            $res['walDiskNumber'] = $this->walDiskNumber;
        }

        if (null !== $this->walStoragePerformanceLevel) {
            $res['walStoragePerformanceLevel'] = $this->walStoragePerformanceLevel;
        }

        if (null !== $this->walStorageSize) {
            $res['walStorageSize'] = $this->walStorageSize;
        }

        if (null !== $this->warehouseType) {
            $res['warehouseType'] = $this->warehouseType;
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
        if (isset($map['cu'])) {
            $model->cu = $map['cu'];
        }

        if (isset($map['diskNumber'])) {
            $model->diskNumber = $map['diskNumber'];
        }

        if (isset($map['diskType'])) {
            $model->diskType = $map['diskType'];
        }

        if (isset($map['localStorageInstanceType'])) {
            $model->localStorageInstanceType = $map['localStorageInstanceType'];
        }

        if (isset($map['nodeGroupName'])) {
            $model->nodeGroupName = $map['nodeGroupName'];
        }

        if (isset($map['residentNodeNumber'])) {
            $model->residentNodeNumber = $map['residentNodeNumber'];
        }

        if (isset($map['specType'])) {
            $model->specType = $map['specType'];
        }

        if (isset($map['storagePerformanceLevel'])) {
            $model->storagePerformanceLevel = $map['storagePerformanceLevel'];
        }

        if (isset($map['storageSize'])) {
            $model->storageSize = $map['storageSize'];
        }

        if (isset($map['walDiskNumber'])) {
            $model->walDiskNumber = $map['walDiskNumber'];
        }

        if (isset($map['walStoragePerformanceLevel'])) {
            $model->walStoragePerformanceLevel = $map['walStoragePerformanceLevel'];
        }

        if (isset($map['walStorageSize'])) {
            $model->walStorageSize = $map['walStorageSize'];
        }

        if (isset($map['warehouseType'])) {
            $model->warehouseType = $map['warehouseType'];
        }

        return $model;
    }
}
