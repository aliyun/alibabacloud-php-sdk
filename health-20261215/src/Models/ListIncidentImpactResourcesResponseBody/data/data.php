<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentImpactResourcesResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentImpactResourcesResponseBody\data\data\product;
use AlibabaCloud\SDK\Health\V20261215\Models\ListIncidentImpactResourcesResponseBody\data\data\region;

class data extends Model
{
    /**
     * @var product
     */
    public $product;

    /**
     * @var region
     */
    public $region;

    /**
     * @var string
     */
    public $resourceId;
    protected $_name = [
        'product' => 'Product',
        'region' => 'Region',
        'resourceId' => 'ResourceId',
    ];

    public function validate()
    {
        if (null !== $this->product) {
            $this->product->validate();
        }
        if (null !== $this->region) {
            $this->region->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->product) {
            $res['Product'] = null !== $this->product ? $this->product->toArray($noStream) : $this->product;
        }

        if (null !== $this->region) {
            $res['Region'] = null !== $this->region ? $this->region->toArray($noStream) : $this->region;
        }

        if (null !== $this->resourceId) {
            $res['ResourceId'] = $this->resourceId;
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
        if (isset($map['Product'])) {
            $model->product = product::fromMap($map['Product']);
        }

        if (isset($map['Region'])) {
            $model->region = region::fromMap($map['Region']);
        }

        if (isset($map['ResourceId'])) {
            $model->resourceId = $map['ResourceId'];
        }

        return $model;
    }
}
