<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wafopenapi\V20170930\Models;

use AlibabaCloud\Dara\Model;

class CreateDomainConfigRequest extends Model
{
    /**
     * @var string
     */
    public $caller;

    /**
     * @var string
     */
    public $domain;

    /**
     * @var string
     */
    public $httpPort;

    /**
     * @var int
     */
    public $httpToUserIp;

    /**
     * @var string
     */
    public $httpsPort;

    /**
     * @var int
     */
    public $httpsRedirect;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var int
     */
    public $isAccessProduct;

    /**
     * @var int
     */
    public $isNonStandardPort;

    /**
     * @var int
     */
    public $loadBalancing;

    /**
     * @var string
     */
    public $protocols;

    /**
     * @var string
     */
    public $region;

    /**
     * @var int
     */
    public $resourceOwnerId;

    /**
     * @var int
     */
    public $rsType;

    /**
     * @var string
     */
    public $sourceIps;
    protected $_name = [
        'caller' => 'Caller',
        'domain' => 'Domain',
        'httpPort' => 'HttpPort',
        'httpToUserIp' => 'HttpToUserIp',
        'httpsPort' => 'HttpsPort',
        'httpsRedirect' => 'HttpsRedirect',
        'instanceId' => 'InstanceId',
        'isAccessProduct' => 'IsAccessProduct',
        'isNonStandardPort' => 'IsNonStandardPort',
        'loadBalancing' => 'LoadBalancing',
        'protocols' => 'Protocols',
        'region' => 'Region',
        'resourceOwnerId' => 'ResourceOwnerId',
        'rsType' => 'RsType',
        'sourceIps' => 'SourceIps',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->caller) {
            $res['Caller'] = $this->caller;
        }

        if (null !== $this->domain) {
            $res['Domain'] = $this->domain;
        }

        if (null !== $this->httpPort) {
            $res['HttpPort'] = $this->httpPort;
        }

        if (null !== $this->httpToUserIp) {
            $res['HttpToUserIp'] = $this->httpToUserIp;
        }

        if (null !== $this->httpsPort) {
            $res['HttpsPort'] = $this->httpsPort;
        }

        if (null !== $this->httpsRedirect) {
            $res['HttpsRedirect'] = $this->httpsRedirect;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->isAccessProduct) {
            $res['IsAccessProduct'] = $this->isAccessProduct;
        }

        if (null !== $this->isNonStandardPort) {
            $res['IsNonStandardPort'] = $this->isNonStandardPort;
        }

        if (null !== $this->loadBalancing) {
            $res['LoadBalancing'] = $this->loadBalancing;
        }

        if (null !== $this->protocols) {
            $res['Protocols'] = $this->protocols;
        }

        if (null !== $this->region) {
            $res['Region'] = $this->region;
        }

        if (null !== $this->resourceOwnerId) {
            $res['ResourceOwnerId'] = $this->resourceOwnerId;
        }

        if (null !== $this->rsType) {
            $res['RsType'] = $this->rsType;
        }

        if (null !== $this->sourceIps) {
            $res['SourceIps'] = $this->sourceIps;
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
        if (isset($map['Caller'])) {
            $model->caller = $map['Caller'];
        }

        if (isset($map['Domain'])) {
            $model->domain = $map['Domain'];
        }

        if (isset($map['HttpPort'])) {
            $model->httpPort = $map['HttpPort'];
        }

        if (isset($map['HttpToUserIp'])) {
            $model->httpToUserIp = $map['HttpToUserIp'];
        }

        if (isset($map['HttpsPort'])) {
            $model->httpsPort = $map['HttpsPort'];
        }

        if (isset($map['HttpsRedirect'])) {
            $model->httpsRedirect = $map['HttpsRedirect'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['IsAccessProduct'])) {
            $model->isAccessProduct = $map['IsAccessProduct'];
        }

        if (isset($map['IsNonStandardPort'])) {
            $model->isNonStandardPort = $map['IsNonStandardPort'];
        }

        if (isset($map['LoadBalancing'])) {
            $model->loadBalancing = $map['LoadBalancing'];
        }

        if (isset($map['Protocols'])) {
            $model->protocols = $map['Protocols'];
        }

        if (isset($map['Region'])) {
            $model->region = $map['Region'];
        }

        if (isset($map['ResourceOwnerId'])) {
            $model->resourceOwnerId = $map['ResourceOwnerId'];
        }

        if (isset($map['RsType'])) {
            $model->rsType = $map['RsType'];
        }

        if (isset($map['SourceIps'])) {
            $model->sourceIps = $map['SourceIps'];
        }

        return $model;
    }
}
