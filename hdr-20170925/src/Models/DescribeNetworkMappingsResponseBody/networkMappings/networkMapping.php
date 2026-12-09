<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models\DescribeNetworkMappingsResponseBody\networkMappings;

use AlibabaCloud\Dara\Model;

class networkMapping extends Model
{
    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $errorCode;

    /**
     * @var string
     */
    public $errorParams;

    /**
     * @var string
     */
    public $networkMappingId;

    /**
     * @var string
     */
    public $primaryInfrastructureId;

    /**
     * @var string
     */
    public $primaryNetworkDetail;

    /**
     * @var string
     */
    public $primaryNetworkId;

    /**
     * @var string
     */
    public $primaryNetworkName;

    /**
     * @var string
     */
    public $secondaryInfrastructureId;

    /**
     * @var string
     */
    public $secondaryNetworkDetail;

    /**
     * @var string
     */
    public $secondaryNetworkId;

    /**
     * @var string
     */
    public $secondaryNetworkName;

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
    public $status;

    /**
     * @var string
     */
    public $zoneMappingId;
    protected $_name = [
        'createTime' => 'CreateTime',
        'errorCode' => 'ErrorCode',
        'errorParams' => 'ErrorParams',
        'networkMappingId' => 'NetworkMappingId',
        'primaryInfrastructureId' => 'PrimaryInfrastructureId',
        'primaryNetworkDetail' => 'PrimaryNetworkDetail',
        'primaryNetworkId' => 'PrimaryNetworkId',
        'primaryNetworkName' => 'PrimaryNetworkName',
        'secondaryInfrastructureId' => 'SecondaryInfrastructureId',
        'secondaryNetworkDetail' => 'SecondaryNetworkDetail',
        'secondaryNetworkId' => 'SecondaryNetworkId',
        'secondaryNetworkName' => 'SecondaryNetworkName',
        'sitePairId' => 'SitePairId',
        'siteScopeType' => 'SiteScopeType',
        'status' => 'Status',
        'zoneMappingId' => 'ZoneMappingId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->errorCode) {
            $res['ErrorCode'] = $this->errorCode;
        }

        if (null !== $this->errorParams) {
            $res['ErrorParams'] = $this->errorParams;
        }

        if (null !== $this->networkMappingId) {
            $res['NetworkMappingId'] = $this->networkMappingId;
        }

        if (null !== $this->primaryInfrastructureId) {
            $res['PrimaryInfrastructureId'] = $this->primaryInfrastructureId;
        }

        if (null !== $this->primaryNetworkDetail) {
            $res['PrimaryNetworkDetail'] = $this->primaryNetworkDetail;
        }

        if (null !== $this->primaryNetworkId) {
            $res['PrimaryNetworkId'] = $this->primaryNetworkId;
        }

        if (null !== $this->primaryNetworkName) {
            $res['PrimaryNetworkName'] = $this->primaryNetworkName;
        }

        if (null !== $this->secondaryInfrastructureId) {
            $res['SecondaryInfrastructureId'] = $this->secondaryInfrastructureId;
        }

        if (null !== $this->secondaryNetworkDetail) {
            $res['SecondaryNetworkDetail'] = $this->secondaryNetworkDetail;
        }

        if (null !== $this->secondaryNetworkId) {
            $res['SecondaryNetworkId'] = $this->secondaryNetworkId;
        }

        if (null !== $this->secondaryNetworkName) {
            $res['SecondaryNetworkName'] = $this->secondaryNetworkName;
        }

        if (null !== $this->sitePairId) {
            $res['SitePairId'] = $this->sitePairId;
        }

        if (null !== $this->siteScopeType) {
            $res['SiteScopeType'] = $this->siteScopeType;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['ErrorCode'])) {
            $model->errorCode = $map['ErrorCode'];
        }

        if (isset($map['ErrorParams'])) {
            $model->errorParams = $map['ErrorParams'];
        }

        if (isset($map['NetworkMappingId'])) {
            $model->networkMappingId = $map['NetworkMappingId'];
        }

        if (isset($map['PrimaryInfrastructureId'])) {
            $model->primaryInfrastructureId = $map['PrimaryInfrastructureId'];
        }

        if (isset($map['PrimaryNetworkDetail'])) {
            $model->primaryNetworkDetail = $map['PrimaryNetworkDetail'];
        }

        if (isset($map['PrimaryNetworkId'])) {
            $model->primaryNetworkId = $map['PrimaryNetworkId'];
        }

        if (isset($map['PrimaryNetworkName'])) {
            $model->primaryNetworkName = $map['PrimaryNetworkName'];
        }

        if (isset($map['SecondaryInfrastructureId'])) {
            $model->secondaryInfrastructureId = $map['SecondaryInfrastructureId'];
        }

        if (isset($map['SecondaryNetworkDetail'])) {
            $model->secondaryNetworkDetail = $map['SecondaryNetworkDetail'];
        }

        if (isset($map['SecondaryNetworkId'])) {
            $model->secondaryNetworkId = $map['SecondaryNetworkId'];
        }

        if (isset($map['SecondaryNetworkName'])) {
            $model->secondaryNetworkName = $map['SecondaryNetworkName'];
        }

        if (isset($map['SitePairId'])) {
            $model->sitePairId = $map['SitePairId'];
        }

        if (isset($map['SiteScopeType'])) {
            $model->siteScopeType = $map['SiteScopeType'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['ZoneMappingId'])) {
            $model->zoneMappingId = $map['ZoneMappingId'];
        }

        return $model;
    }
}
