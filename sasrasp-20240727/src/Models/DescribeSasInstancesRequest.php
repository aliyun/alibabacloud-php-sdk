<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SasRasp\V20240727\Models;

use AlibabaCloud\Dara\Model;

class DescribeSasInstancesRequest extends Model
{
    /**
     * @var string
     */
    public $accessMethod;

    /**
     * @var string
     */
    public $agentVersion;

    /**
     * @var string
     */
    public $applicationId;

    /**
     * @var bool
     */
    public $circuitSwitch;

    /**
     * @var string[]
     */
    public $hostIdList;

    /**
     * @var string
     */
    public $hostName;

    /**
     * @var string
     */
    public $hostname;

    /**
     * @var string
     */
    public $ip;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $raspType;

    /**
     * @var int
     */
    public $saleValidity;

    /**
     * @var string
     */
    public $state;
    protected $_name = [
        'accessMethod' => 'AccessMethod',
        'agentVersion' => 'AgentVersion',
        'applicationId' => 'ApplicationId',
        'circuitSwitch' => 'CircuitSwitch',
        'hostIdList' => 'HostIdList',
        'hostName' => 'HostName',
        'hostname' => 'Hostname',
        'ip' => 'Ip',
        'pageNumber' => 'PageNumber',
        'pageSize' => 'PageSize',
        'raspType' => 'RaspType',
        'saleValidity' => 'SaleValidity',
        'state' => 'State',
    ];

    public function validate()
    {
        if (\is_array($this->hostIdList)) {
            Model::validateArray($this->hostIdList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessMethod) {
            $res['AccessMethod'] = $this->accessMethod;
        }

        if (null !== $this->agentVersion) {
            $res['AgentVersion'] = $this->agentVersion;
        }

        if (null !== $this->applicationId) {
            $res['ApplicationId'] = $this->applicationId;
        }

        if (null !== $this->circuitSwitch) {
            $res['CircuitSwitch'] = $this->circuitSwitch;
        }

        if (null !== $this->hostIdList) {
            if (\is_array($this->hostIdList)) {
                $res['HostIdList'] = [];
                $n1 = 0;
                foreach ($this->hostIdList as $item1) {
                    $res['HostIdList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->hostName) {
            $res['HostName'] = $this->hostName;
        }

        if (null !== $this->hostname) {
            $res['Hostname'] = $this->hostname;
        }

        if (null !== $this->ip) {
            $res['Ip'] = $this->ip;
        }

        if (null !== $this->pageNumber) {
            $res['PageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->raspType) {
            $res['RaspType'] = $this->raspType;
        }

        if (null !== $this->saleValidity) {
            $res['SaleValidity'] = $this->saleValidity;
        }

        if (null !== $this->state) {
            $res['State'] = $this->state;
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
        if (isset($map['AccessMethod'])) {
            $model->accessMethod = $map['AccessMethod'];
        }

        if (isset($map['AgentVersion'])) {
            $model->agentVersion = $map['AgentVersion'];
        }

        if (isset($map['ApplicationId'])) {
            $model->applicationId = $map['ApplicationId'];
        }

        if (isset($map['CircuitSwitch'])) {
            $model->circuitSwitch = $map['CircuitSwitch'];
        }

        if (isset($map['HostIdList'])) {
            if (!empty($map['HostIdList'])) {
                $model->hostIdList = [];
                $n1 = 0;
                foreach ($map['HostIdList'] as $item1) {
                    $model->hostIdList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['HostName'])) {
            $model->hostName = $map['HostName'];
        }

        if (isset($map['Hostname'])) {
            $model->hostname = $map['Hostname'];
        }

        if (isset($map['Ip'])) {
            $model->ip = $map['Ip'];
        }

        if (isset($map['PageNumber'])) {
            $model->pageNumber = $map['PageNumber'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['RaspType'])) {
            $model->raspType = $map['RaspType'];
        }

        if (isset($map['SaleValidity'])) {
            $model->saleValidity = $map['SaleValidity'];
        }

        if (isset($map['State'])) {
            $model->state = $map['State'];
        }

        return $model;
    }
}
