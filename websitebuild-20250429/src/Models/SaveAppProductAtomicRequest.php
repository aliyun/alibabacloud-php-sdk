<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class SaveAppProductAtomicRequest extends Model
{
    /**
     * @var string
     */
    public $bizId;

    /**
     * @var string[]
     */
    public $categoryIds;

    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var int
     */
    public $expectedRevision;

    /**
     * @var string
     */
    public $externalSyncKey;

    /**
     * @var mixed[]
     */
    public $product;

    /**
     * @var string
     */
    public $productId;

    /**
     * @var mixed[][]
     */
    public $skus;

    /**
     * @var string
     */
    public $syncMode;
    protected $_name = [
        'bizId' => 'BizId',
        'categoryIds' => 'CategoryIds',
        'clientToken' => 'ClientToken',
        'expectedRevision' => 'ExpectedRevision',
        'externalSyncKey' => 'ExternalSyncKey',
        'product' => 'Product',
        'productId' => 'ProductId',
        'skus' => 'Skus',
        'syncMode' => 'SyncMode',
    ];

    public function validate()
    {
        if (\is_array($this->categoryIds)) {
            Model::validateArray($this->categoryIds);
        }
        if (\is_array($this->product)) {
            Model::validateArray($this->product);
        }
        if (\is_array($this->skus)) {
            Model::validateArray($this->skus);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizId) {
            $res['BizId'] = $this->bizId;
        }

        if (null !== $this->categoryIds) {
            if (\is_array($this->categoryIds)) {
                $res['CategoryIds'] = [];
                $n1 = 0;
                foreach ($this->categoryIds as $item1) {
                    $res['CategoryIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->expectedRevision) {
            $res['ExpectedRevision'] = $this->expectedRevision;
        }

        if (null !== $this->externalSyncKey) {
            $res['ExternalSyncKey'] = $this->externalSyncKey;
        }

        if (null !== $this->product) {
            if (\is_array($this->product)) {
                $res['Product'] = [];
                foreach ($this->product as $key1 => $value1) {
                    $res['Product'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->productId) {
            $res['ProductId'] = $this->productId;
        }

        if (null !== $this->skus) {
            if (\is_array($this->skus)) {
                $res['Skus'] = [];
                $n1 = 0;
                foreach ($this->skus as $item1) {
                    if (\is_array($item1)) {
                        $res['Skus'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['Skus'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (null !== $this->syncMode) {
            $res['SyncMode'] = $this->syncMode;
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
        if (isset($map['BizId'])) {
            $model->bizId = $map['BizId'];
        }

        if (isset($map['CategoryIds'])) {
            if (!empty($map['CategoryIds'])) {
                $model->categoryIds = [];
                $n1 = 0;
                foreach ($map['CategoryIds'] as $item1) {
                    $model->categoryIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['ExpectedRevision'])) {
            $model->expectedRevision = $map['ExpectedRevision'];
        }

        if (isset($map['ExternalSyncKey'])) {
            $model->externalSyncKey = $map['ExternalSyncKey'];
        }

        if (isset($map['Product'])) {
            if (!empty($map['Product'])) {
                $model->product = [];
                foreach ($map['Product'] as $key1 => $value1) {
                    $model->product[$key1] = $value1;
                }
            }
        }

        if (isset($map['ProductId'])) {
            $model->productId = $map['ProductId'];
        }

        if (isset($map['Skus'])) {
            if (!empty($map['Skus'])) {
                $model->skus = [];
                $n1 = 0;
                foreach ($map['Skus'] as $item1) {
                    if (!empty($item1)) {
                        $model->skus[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->skus[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (isset($map['SyncMode'])) {
            $model->syncMode = $map['SyncMode'];
        }

        return $model;
    }
}
