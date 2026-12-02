<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class UpdateNetworkMappingRequest extends Model
{
    /**
     * @var string
     */
    public $drInfrastructureId;

    /**
     * @var string
     */
    public $networkMappingId;

    /**
     * @var string
     */
    public $primaryNetworkId;

    /**
     * @var string
     */
    public $productInfrastructureId;

    /**
     * @var string
     */
    public $secondaryNetworkId;

    /**
     * @var string
     */
    public $sitePairId;

    /**
     * @var string
     */
    public $siteScopeType;
    protected $_name = [
        'drInfrastructureId' => 'DrInfrastructureId',
        'networkMappingId' => 'NetworkMappingId',
        'primaryNetworkId' => 'PrimaryNetworkId',
        'productInfrastructureId' => 'ProductInfrastructureId',
        'secondaryNetworkId' => 'SecondaryNetworkId',
        'sitePairId' => 'SitePairId',
        'siteScopeType' => 'SiteScopeType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->drInfrastructureId) {
            $res['DrInfrastructureId'] = $this->drInfrastructureId;
        }

        if (null !== $this->networkMappingId) {
            $res['NetworkMappingId'] = $this->networkMappingId;
        }

        if (null !== $this->primaryNetworkId) {
            $res['PrimaryNetworkId'] = $this->primaryNetworkId;
        }

        if (null !== $this->productInfrastructureId) {
            $res['ProductInfrastructureId'] = $this->productInfrastructureId;
        }

        if (null !== $this->secondaryNetworkId) {
            $res['SecondaryNetworkId'] = $this->secondaryNetworkId;
        }

        if (null !== $this->sitePairId) {
            $res['SitePairId'] = $this->sitePairId;
        }

        if (null !== $this->siteScopeType) {
            $res['SiteScopeType'] = $this->siteScopeType;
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
        if (isset($map['DrInfrastructureId'])) {
            $model->drInfrastructureId = $map['DrInfrastructureId'];
        }

        if (isset($map['NetworkMappingId'])) {
            $model->networkMappingId = $map['NetworkMappingId'];
        }

        if (isset($map['PrimaryNetworkId'])) {
            $model->primaryNetworkId = $map['PrimaryNetworkId'];
        }

        if (isset($map['ProductInfrastructureId'])) {
            $model->productInfrastructureId = $map['ProductInfrastructureId'];
        }

        if (isset($map['SecondaryNetworkId'])) {
            $model->secondaryNetworkId = $map['SecondaryNetworkId'];
        }

        if (isset($map['SitePairId'])) {
            $model->sitePairId = $map['SitePairId'];
        }

        if (isset($map['SiteScopeType'])) {
            $model->siteScopeType = $map['SiteScopeType'];
        }

        return $model;
    }
}
