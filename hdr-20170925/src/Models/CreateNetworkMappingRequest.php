<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class CreateNetworkMappingRequest extends Model
{
    /**
     * @var string
     */
    public $primaryInfrastructureId;

    /**
     * @var string
     */
    public $primaryNetworkId;

    /**
     * @var string
     */
    public $secondaryInfrastructureId;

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

    /**
     * @var string
     */
    public $zoneMappingId;
    protected $_name = [
        'primaryInfrastructureId' => 'PrimaryInfrastructureId',
        'primaryNetworkId' => 'PrimaryNetworkId',
        'secondaryInfrastructureId' => 'SecondaryInfrastructureId',
        'secondaryNetworkId' => 'SecondaryNetworkId',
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
        if (null !== $this->primaryInfrastructureId) {
            $res['PrimaryInfrastructureId'] = $this->primaryInfrastructureId;
        }

        if (null !== $this->primaryNetworkId) {
            $res['PrimaryNetworkId'] = $this->primaryNetworkId;
        }

        if (null !== $this->secondaryInfrastructureId) {
            $res['SecondaryInfrastructureId'] = $this->secondaryInfrastructureId;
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
        if (isset($map['PrimaryInfrastructureId'])) {
            $model->primaryInfrastructureId = $map['PrimaryInfrastructureId'];
        }

        if (isset($map['PrimaryNetworkId'])) {
            $model->primaryNetworkId = $map['PrimaryNetworkId'];
        }

        if (isset($map['SecondaryInfrastructureId'])) {
            $model->secondaryInfrastructureId = $map['SecondaryInfrastructureId'];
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

        if (isset($map['ZoneMappingId'])) {
            $model->zoneMappingId = $map['ZoneMappingId'];
        }

        return $model;
    }
}
