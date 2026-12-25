<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models;

use AlibabaCloud\Dara\Model;

class CreateGatewayCacheDiskRequest extends Model
{
    /**
     * @var string
     */
    public $cacheDiskCategory;

    /**
     * @var int
     */
    public $cacheDiskSizeInGB;

    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var string
     */
    public $performanceLevel;

    /**
     * @var string
     */
    public $securityToken;
    protected $_name = [
        'cacheDiskCategory' => 'CacheDiskCategory',
        'cacheDiskSizeInGB' => 'CacheDiskSizeInGB',
        'gatewayId' => 'GatewayId',
        'performanceLevel' => 'PerformanceLevel',
        'securityToken' => 'SecurityToken',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cacheDiskCategory) {
            $res['CacheDiskCategory'] = $this->cacheDiskCategory;
        }

        if (null !== $this->cacheDiskSizeInGB) {
            $res['CacheDiskSizeInGB'] = $this->cacheDiskSizeInGB;
        }

        if (null !== $this->gatewayId) {
            $res['GatewayId'] = $this->gatewayId;
        }

        if (null !== $this->performanceLevel) {
            $res['PerformanceLevel'] = $this->performanceLevel;
        }

        if (null !== $this->securityToken) {
            $res['SecurityToken'] = $this->securityToken;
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
        if (isset($map['CacheDiskCategory'])) {
            $model->cacheDiskCategory = $map['CacheDiskCategory'];
        }

        if (isset($map['CacheDiskSizeInGB'])) {
            $model->cacheDiskSizeInGB = $map['CacheDiskSizeInGB'];
        }

        if (isset($map['GatewayId'])) {
            $model->gatewayId = $map['GatewayId'];
        }

        if (isset($map['PerformanceLevel'])) {
            $model->performanceLevel = $map['PerformanceLevel'];
        }

        if (isset($map['SecurityToken'])) {
            $model->securityToken = $map['SecurityToken'];
        }

        return $model;
    }
}
