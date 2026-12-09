<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class DescribeNetworkMappingsRequest extends Model
{
    /**
     * @var string
     */
    public $networkMappingId;

    /**
     * @var string
     */
    public $sitePairId;

    /**
     * @var string
     */
    public $siteScopeType;

    /**
     * @var string
     */
    public $zoneMappingId;
    protected $_name = [
        'networkMappingId' => 'NetworkMappingId',
        'sitePairId' => 'SitePairId',
        'siteScopeType' => 'SiteScopeType',
        'zoneMappingId' => 'ZoneMappingId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->networkMappingId) {
            $res['NetworkMappingId'] = $this->networkMappingId;
        }

        if (null !== $this->sitePairId) {
            $res['SitePairId'] = $this->sitePairId;
        }

        if (null !== $this->siteScopeType) {
            $res['SiteScopeType'] = $this->siteScopeType;
        }

        if (null !== $this->zoneMappingId) {
            $res['ZoneMappingId'] = $this->zoneMappingId;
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
        if (isset($map['NetworkMappingId'])) {
            $model->networkMappingId = $map['NetworkMappingId'];
        }

        if (isset($map['SitePairId'])) {
            $model->sitePairId = $map['SitePairId'];
        }

        if (isset($map['SiteScopeType'])) {
            $model->siteScopeType = $map['SiteScopeType'];
        }

        if (isset($map['ZoneMappingId'])) {
            $model->zoneMappingId = $map['ZoneMappingId'];
        }

        return $model;
    }
}
