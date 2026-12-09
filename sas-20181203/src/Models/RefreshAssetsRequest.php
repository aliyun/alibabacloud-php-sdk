<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class RefreshAssetsRequest extends Model
{
    /**
     * @var string
     */
    public $assetType;

    /**
     * @var int[]
     */
    public $authIds;

    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var int
     */
    public $cloudAssetSubType;

    /**
     * @var int
     */
    public $cloudAssetType;

    /**
     * @var string[]
     */
    public $clusterIds;

    /**
     * @var int
     */
    public $resourceDirectoryAccountId;

    /**
     * @var string[]
     */
    public $scopeIds;

    /**
     * @var int
     */
    public $vendor;
    protected $_name = [
        'assetType' => 'AssetType',
        'authIds' => 'AuthIds',
        'clientToken' => 'ClientToken',
        'cloudAssetSubType' => 'CloudAssetSubType',
        'cloudAssetType' => 'CloudAssetType',
        'clusterIds' => 'ClusterIds',
        'resourceDirectoryAccountId' => 'ResourceDirectoryAccountId',
        'scopeIds' => 'ScopeIds',
        'vendor' => 'Vendor',
    ];

    public function validate()
    {
        if (\is_array($this->authIds)) {
            Model::validateArray($this->authIds);
        }
        if (\is_array($this->clusterIds)) {
            Model::validateArray($this->clusterIds);
        }
        if (\is_array($this->scopeIds)) {
            Model::validateArray($this->scopeIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assetType) {
            $res['AssetType'] = $this->assetType;
        }

        if (null !== $this->authIds) {
            if (\is_array($this->authIds)) {
                $res['AuthIds'] = [];
                $n1 = 0;
                foreach ($this->authIds as $item1) {
                    $res['AuthIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->cloudAssetSubType) {
            $res['CloudAssetSubType'] = $this->cloudAssetSubType;
        }

        if (null !== $this->cloudAssetType) {
            $res['CloudAssetType'] = $this->cloudAssetType;
        }

        if (null !== $this->clusterIds) {
            if (\is_array($this->clusterIds)) {
                $res['ClusterIds'] = [];
                $n1 = 0;
                foreach ($this->clusterIds as $item1) {
                    $res['ClusterIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->resourceDirectoryAccountId) {
            $res['ResourceDirectoryAccountId'] = $this->resourceDirectoryAccountId;
        }

        if (null !== $this->scopeIds) {
            if (\is_array($this->scopeIds)) {
                $res['ScopeIds'] = [];
                $n1 = 0;
                foreach ($this->scopeIds as $item1) {
                    $res['ScopeIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->vendor) {
            $res['Vendor'] = $this->vendor;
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
        if (isset($map['AssetType'])) {
            $model->assetType = $map['AssetType'];
        }

        if (isset($map['AuthIds'])) {
            if (!empty($map['AuthIds'])) {
                $model->authIds = [];
                $n1 = 0;
                foreach ($map['AuthIds'] as $item1) {
                    $model->authIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['CloudAssetSubType'])) {
            $model->cloudAssetSubType = $map['CloudAssetSubType'];
        }

        if (isset($map['CloudAssetType'])) {
            $model->cloudAssetType = $map['CloudAssetType'];
        }

        if (isset($map['ClusterIds'])) {
            if (!empty($map['ClusterIds'])) {
                $model->clusterIds = [];
                $n1 = 0;
                foreach ($map['ClusterIds'] as $item1) {
                    $model->clusterIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ResourceDirectoryAccountId'])) {
            $model->resourceDirectoryAccountId = $map['ResourceDirectoryAccountId'];
        }

        if (isset($map['ScopeIds'])) {
            if (!empty($map['ScopeIds'])) {
                $model->scopeIds = [];
                $n1 = 0;
                foreach ($map['ScopeIds'] as $item1) {
                    $model->scopeIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Vendor'])) {
            $model->vendor = $map['Vendor'];
        }

        return $model;
    }
}
