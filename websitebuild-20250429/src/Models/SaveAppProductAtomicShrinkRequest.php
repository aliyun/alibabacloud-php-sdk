<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class SaveAppProductAtomicShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $bizId;

    /**
     * @var string
     */
    public $categoryIdsShrink;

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
     * @var string
     */
    public $productShrink;

    /**
     * @var string
     */
    public $productId;

    /**
     * @var string
     */
    public $skusShrink;

    /**
     * @var string
     */
    public $syncMode;
    protected $_name = [
        'bizId' => 'BizId',
        'categoryIdsShrink' => 'CategoryIds',
        'clientToken' => 'ClientToken',
        'expectedRevision' => 'ExpectedRevision',
        'externalSyncKey' => 'ExternalSyncKey',
        'productShrink' => 'Product',
        'productId' => 'ProductId',
        'skusShrink' => 'Skus',
        'syncMode' => 'SyncMode',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizId) {
            $res['BizId'] = $this->bizId;
        }

        if (null !== $this->categoryIdsShrink) {
            $res['CategoryIds'] = $this->categoryIdsShrink;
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

        if (null !== $this->productShrink) {
            $res['Product'] = $this->productShrink;
        }

        if (null !== $this->productId) {
            $res['ProductId'] = $this->productId;
        }

        if (null !== $this->skusShrink) {
            $res['Skus'] = $this->skusShrink;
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
            $model->categoryIdsShrink = $map['CategoryIds'];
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
            $model->productShrink = $map['Product'];
        }

        if (isset($map['ProductId'])) {
            $model->productId = $map['ProductId'];
        }

        if (isset($map['Skus'])) {
            $model->skusShrink = $map['Skus'];
        }

        if (isset($map['SyncMode'])) {
            $model->syncMode = $map['SyncMode'];
        }

        return $model;
    }
}
