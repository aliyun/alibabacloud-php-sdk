<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class CloudLensSubscription extends Model
{
    /**
     * @var bool
     */
    public $autoIntegration;

    /**
     * @var string
     */
    public $bindStorageInstanceId;

    /**
     * @var string
     */
    public $edition;

    /**
     * @var string
     */
    public $entityType;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string
     */
    public $ownerInstanceId;

    /**
     * @var string
     */
    public $product;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $scope;

    /**
     * @var string
     */
    public $source;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $subscriptionId;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'autoIntegration' => 'autoIntegration',
        'bindStorageInstanceId' => 'bindStorageInstanceId',
        'edition' => 'edition',
        'entityType' => 'entityType',
        'instanceId' => 'instanceId',
        'ownerInstanceId' => 'ownerInstanceId',
        'product' => 'product',
        'regionId' => 'regionId',
        'scope' => 'scope',
        'source' => 'source',
        'status' => 'status',
        'subscriptionId' => 'subscriptionId',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->autoIntegration) {
            $res['autoIntegration'] = $this->autoIntegration;
        }

        if (null !== $this->bindStorageInstanceId) {
            $res['bindStorageInstanceId'] = $this->bindStorageInstanceId;
        }

        if (null !== $this->edition) {
            $res['edition'] = $this->edition;
        }

        if (null !== $this->entityType) {
            $res['entityType'] = $this->entityType;
        }

        if (null !== $this->instanceId) {
            $res['instanceId'] = $this->instanceId;
        }

        if (null !== $this->ownerInstanceId) {
            $res['ownerInstanceId'] = $this->ownerInstanceId;
        }

        if (null !== $this->product) {
            $res['product'] = $this->product;
        }

        if (null !== $this->regionId) {
            $res['regionId'] = $this->regionId;
        }

        if (null !== $this->scope) {
            $res['scope'] = $this->scope;
        }

        if (null !== $this->source) {
            $res['source'] = $this->source;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->subscriptionId) {
            $res['subscriptionId'] = $this->subscriptionId;
        }

        if (null !== $this->workspace) {
            $res['workspace'] = $this->workspace;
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
        if (isset($map['autoIntegration'])) {
            $model->autoIntegration = $map['autoIntegration'];
        }

        if (isset($map['bindStorageInstanceId'])) {
            $model->bindStorageInstanceId = $map['bindStorageInstanceId'];
        }

        if (isset($map['edition'])) {
            $model->edition = $map['edition'];
        }

        if (isset($map['entityType'])) {
            $model->entityType = $map['entityType'];
        }

        if (isset($map['instanceId'])) {
            $model->instanceId = $map['instanceId'];
        }

        if (isset($map['ownerInstanceId'])) {
            $model->ownerInstanceId = $map['ownerInstanceId'];
        }

        if (isset($map['product'])) {
            $model->product = $map['product'];
        }

        if (isset($map['regionId'])) {
            $model->regionId = $map['regionId'];
        }

        if (isset($map['scope'])) {
            $model->scope = $map['scope'];
        }

        if (isset($map['source'])) {
            $model->source = $map['source'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['subscriptionId'])) {
            $model->subscriptionId = $map['subscriptionId'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
