<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\NAS\V20170626\Models;

use AlibabaCloud\Dara\Model;

class DescribePriceRequest extends Model
{
    /**
     * @var int
     */
    public $capacity;

    /**
     * @var bool
     */
    public $dryRun;

    /**
     * @var bool
     */
    public $enableLifecycleRules;

    /**
     * @var bool
     */
    public $enableRecycleBin;

    /**
     * @var int
     */
    public $encryptType;

    /**
     * @var string
     */
    public $fileSystemType;

    /**
     * @var string
     */
    public $hpnZone;

    /**
     * @var string
     */
    public $protocolType;

    /**
     * @var int
     */
    public $readCacheCapacity;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $storageType;

    /**
     * @var string
     */
    public $zoneId;
    protected $_name = [
        'capacity' => 'Capacity',
        'dryRun' => 'DryRun',
        'enableLifecycleRules' => 'EnableLifecycleRules',
        'enableRecycleBin' => 'EnableRecycleBin',
        'encryptType' => 'EncryptType',
        'fileSystemType' => 'FileSystemType',
        'hpnZone' => 'HpnZone',
        'protocolType' => 'ProtocolType',
        'readCacheCapacity' => 'ReadCacheCapacity',
        'regionId' => 'RegionId',
        'storageType' => 'StorageType',
        'zoneId' => 'ZoneId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->capacity) {
            $res['Capacity'] = $this->capacity;
        }

        if (null !== $this->dryRun) {
            $res['DryRun'] = $this->dryRun;
        }

        if (null !== $this->enableLifecycleRules) {
            $res['EnableLifecycleRules'] = $this->enableLifecycleRules;
        }

        if (null !== $this->enableRecycleBin) {
            $res['EnableRecycleBin'] = $this->enableRecycleBin;
        }

        if (null !== $this->encryptType) {
            $res['EncryptType'] = $this->encryptType;
        }

        if (null !== $this->fileSystemType) {
            $res['FileSystemType'] = $this->fileSystemType;
        }

        if (null !== $this->hpnZone) {
            $res['HpnZone'] = $this->hpnZone;
        }

        if (null !== $this->protocolType) {
            $res['ProtocolType'] = $this->protocolType;
        }

        if (null !== $this->readCacheCapacity) {
            $res['ReadCacheCapacity'] = $this->readCacheCapacity;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->storageType) {
            $res['StorageType'] = $this->storageType;
        }

        if (null !== $this->zoneId) {
            $res['ZoneId'] = $this->zoneId;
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
        if (isset($map['Capacity'])) {
            $model->capacity = $map['Capacity'];
        }

        if (isset($map['DryRun'])) {
            $model->dryRun = $map['DryRun'];
        }

        if (isset($map['EnableLifecycleRules'])) {
            $model->enableLifecycleRules = $map['EnableLifecycleRules'];
        }

        if (isset($map['EnableRecycleBin'])) {
            $model->enableRecycleBin = $map['EnableRecycleBin'];
        }

        if (isset($map['EncryptType'])) {
            $model->encryptType = $map['EncryptType'];
        }

        if (isset($map['FileSystemType'])) {
            $model->fileSystemType = $map['FileSystemType'];
        }

        if (isset($map['HpnZone'])) {
            $model->hpnZone = $map['HpnZone'];
        }

        if (isset($map['ProtocolType'])) {
            $model->protocolType = $map['ProtocolType'];
        }

        if (isset($map['ReadCacheCapacity'])) {
            $model->readCacheCapacity = $map['ReadCacheCapacity'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['StorageType'])) {
            $model->storageType = $map['StorageType'];
        }

        if (isset($map['ZoneId'])) {
            $model->zoneId = $map['ZoneId'];
        }

        return $model;
    }
}
