<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Adb\V20211201\Models;

use AlibabaCloud\Dara\Model;

class ModifyDBClusterRequest extends Model
{
    /**
     * @var int
     */
    public $AINodeNumber;

    /**
     * @var string
     */
    public $AINodeSpec;

    /**
     * @var string
     */
    public $computeResource;

    /**
     * @var string
     */
    public $DBClusterId;

    /**
     * @var bool
     */
    public $enableDefaultResourcePool;

    /**
     * @var string
     */
    public $productForm;

    /**
     * @var string
     */
    public $productVersion;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var int
     */
    public $reservedNodeCount;

    /**
     * @var string
     */
    public $reservedNodeSize;

    /**
     * @var int
     */
    public $routingControllerNodeCountPaid;

    /**
     * @var string
     */
    public $routingControllerNodeSize;

    /**
     * @var string
     */
    public $storageResource;
    protected $_name = [
        'AINodeNumber' => 'AINodeNumber',
        'AINodeSpec' => 'AINodeSpec',
        'computeResource' => 'ComputeResource',
        'DBClusterId' => 'DBClusterId',
        'enableDefaultResourcePool' => 'EnableDefaultResourcePool',
        'productForm' => 'ProductForm',
        'productVersion' => 'ProductVersion',
        'regionId' => 'RegionId',
        'reservedNodeCount' => 'ReservedNodeCount',
        'reservedNodeSize' => 'ReservedNodeSize',
        'routingControllerNodeCountPaid' => 'RoutingControllerNodeCountPaid',
        'routingControllerNodeSize' => 'RoutingControllerNodeSize',
        'storageResource' => 'StorageResource',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->AINodeNumber) {
            $res['AINodeNumber'] = $this->AINodeNumber;
        }

        if (null !== $this->AINodeSpec) {
            $res['AINodeSpec'] = $this->AINodeSpec;
        }

        if (null !== $this->computeResource) {
            $res['ComputeResource'] = $this->computeResource;
        }

        if (null !== $this->DBClusterId) {
            $res['DBClusterId'] = $this->DBClusterId;
        }

        if (null !== $this->enableDefaultResourcePool) {
            $res['EnableDefaultResourcePool'] = $this->enableDefaultResourcePool;
        }

        if (null !== $this->productForm) {
            $res['ProductForm'] = $this->productForm;
        }

        if (null !== $this->productVersion) {
            $res['ProductVersion'] = $this->productVersion;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->reservedNodeCount) {
            $res['ReservedNodeCount'] = $this->reservedNodeCount;
        }

        if (null !== $this->reservedNodeSize) {
            $res['ReservedNodeSize'] = $this->reservedNodeSize;
        }

        if (null !== $this->routingControllerNodeCountPaid) {
            $res['RoutingControllerNodeCountPaid'] = $this->routingControllerNodeCountPaid;
        }

        if (null !== $this->routingControllerNodeSize) {
            $res['RoutingControllerNodeSize'] = $this->routingControllerNodeSize;
        }

        if (null !== $this->storageResource) {
            $res['StorageResource'] = $this->storageResource;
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
        if (isset($map['AINodeNumber'])) {
            $model->AINodeNumber = $map['AINodeNumber'];
        }

        if (isset($map['AINodeSpec'])) {
            $model->AINodeSpec = $map['AINodeSpec'];
        }

        if (isset($map['ComputeResource'])) {
            $model->computeResource = $map['ComputeResource'];
        }

        if (isset($map['DBClusterId'])) {
            $model->DBClusterId = $map['DBClusterId'];
        }

        if (isset($map['EnableDefaultResourcePool'])) {
            $model->enableDefaultResourcePool = $map['EnableDefaultResourcePool'];
        }

        if (isset($map['ProductForm'])) {
            $model->productForm = $map['ProductForm'];
        }

        if (isset($map['ProductVersion'])) {
            $model->productVersion = $map['ProductVersion'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['ReservedNodeCount'])) {
            $model->reservedNodeCount = $map['ReservedNodeCount'];
        }

        if (isset($map['ReservedNodeSize'])) {
            $model->reservedNodeSize = $map['ReservedNodeSize'];
        }

        if (isset($map['RoutingControllerNodeCountPaid'])) {
            $model->routingControllerNodeCountPaid = $map['RoutingControllerNodeCountPaid'];
        }

        if (isset($map['RoutingControllerNodeSize'])) {
            $model->routingControllerNodeSize = $map['RoutingControllerNodeSize'];
        }

        if (isset($map['StorageResource'])) {
            $model->storageResource = $map['StorageResource'];
        }

        return $model;
    }
}
