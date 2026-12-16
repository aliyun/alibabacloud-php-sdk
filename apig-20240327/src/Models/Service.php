<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\Service\outlierDetection;
use AlibabaCloud\SDK\APIG\V20240327\Models\Service\ports;
use AlibabaCloud\SDK\APIG\V20240327\Models\Service\serviceMetaData;
use AlibabaCloud\SDK\APIG\V20240327\Models\Service\versions;

class Service extends Model
{
    /**
     * @var string[]
     */
    public $addresses;

    /**
     * @var AgentServiceConfig
     */
    public $agentServiceConfig;

    /**
     * @var AiServiceConfig
     */
    public $aiServiceConfig;

    /**
     * @var int
     */
    public $createTimestamp;

    /**
     * @var string[]
     */
    public $dnsServers;

    /**
     * @var string
     */
    public $expressType;

    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var string
     */
    public $groupName;

    /**
     * @var ServiceHealthCheck
     */
    public $healthCheck;

    /**
     * @var string
     */
    public $healthStatus;

    /**
     * @var float
     */
    public $healthyPanicThreshold;

    /**
     * @var LabelDetail[]
     */
    public $labelDetails;

    /**
     * @var string
     */
    public $modelProviderId;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $namespace;

    /**
     * @var outlierDetection
     */
    public $outlierDetection;

    /**
     * @var string[]
     */
    public $outlierEndpoints;

    /**
     * @var ports[]
     */
    public $ports;

    /**
     * @var string
     */
    public $protocol;

    /**
     * @var string
     */
    public $qualifier;

    /**
     * @var string
     */
    public $resourceGroupId;

    /**
     * @var string
     */
    public $runtimeDetailErrorCode;

    /**
     * @var string
     */
    public $runtimeDetailStatus;

    /**
     * @var string
     */
    public $serviceFQDN;

    /**
     * @var string
     */
    public $serviceId;

    /**
     * @var serviceMetaData
     */
    public $serviceMetaData;

    /**
     * @var string
     */
    public $sourceType;

    /**
     * @var string[]
     */
    public $unhealthyEndpoints;

    /**
     * @var int
     */
    public $updateTimestamp;

    /**
     * @var bool
     */
    public $useSocks5Proxy;

    /**
     * @var versions[]
     */
    public $versions;
    protected $_name = [
        'addresses' => 'addresses',
        'agentServiceConfig' => 'agentServiceConfig',
        'aiServiceConfig' => 'aiServiceConfig',
        'createTimestamp' => 'createTimestamp',
        'dnsServers' => 'dnsServers',
        'expressType' => 'expressType',
        'gatewayId' => 'gatewayId',
        'groupName' => 'groupName',
        'healthCheck' => 'healthCheck',
        'healthStatus' => 'healthStatus',
        'healthyPanicThreshold' => 'healthyPanicThreshold',
        'labelDetails' => 'labelDetails',
        'modelProviderId' => 'modelProviderId',
        'name' => 'name',
        'namespace' => 'namespace',
        'outlierDetection' => 'outlierDetection',
        'outlierEndpoints' => 'outlierEndpoints',
        'ports' => 'ports',
        'protocol' => 'protocol',
        'qualifier' => 'qualifier',
        'resourceGroupId' => 'resourceGroupId',
        'runtimeDetailErrorCode' => 'runtimeDetailErrorCode',
        'runtimeDetailStatus' => 'runtimeDetailStatus',
        'serviceFQDN' => 'serviceFQDN',
        'serviceId' => 'serviceId',
        'serviceMetaData' => 'serviceMetaData',
        'sourceType' => 'sourceType',
        'unhealthyEndpoints' => 'unhealthyEndpoints',
        'updateTimestamp' => 'updateTimestamp',
        'useSocks5Proxy' => 'useSocks5Proxy',
        'versions' => 'versions',
    ];

    public function validate()
    {
        if (\is_array($this->addresses)) {
            Model::validateArray($this->addresses);
        }
        if (null !== $this->agentServiceConfig) {
            $this->agentServiceConfig->validate();
        }
        if (null !== $this->aiServiceConfig) {
            $this->aiServiceConfig->validate();
        }
        if (\is_array($this->dnsServers)) {
            Model::validateArray($this->dnsServers);
        }
        if (null !== $this->healthCheck) {
            $this->healthCheck->validate();
        }
        if (\is_array($this->labelDetails)) {
            Model::validateArray($this->labelDetails);
        }
        if (null !== $this->outlierDetection) {
            $this->outlierDetection->validate();
        }
        if (\is_array($this->outlierEndpoints)) {
            Model::validateArray($this->outlierEndpoints);
        }
        if (\is_array($this->ports)) {
            Model::validateArray($this->ports);
        }
        if (null !== $this->serviceMetaData) {
            $this->serviceMetaData->validate();
        }
        if (\is_array($this->unhealthyEndpoints)) {
            Model::validateArray($this->unhealthyEndpoints);
        }
        if (\is_array($this->versions)) {
            Model::validateArray($this->versions);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->addresses) {
            if (\is_array($this->addresses)) {
                $res['addresses'] = [];
                $n1 = 0;
                foreach ($this->addresses as $item1) {
                    $res['addresses'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->agentServiceConfig) {
            $res['agentServiceConfig'] = null !== $this->agentServiceConfig ? $this->agentServiceConfig->toArray($noStream) : $this->agentServiceConfig;
        }

        if (null !== $this->aiServiceConfig) {
            $res['aiServiceConfig'] = null !== $this->aiServiceConfig ? $this->aiServiceConfig->toArray($noStream) : $this->aiServiceConfig;
        }

        if (null !== $this->createTimestamp) {
            $res['createTimestamp'] = $this->createTimestamp;
        }

        if (null !== $this->dnsServers) {
            if (\is_array($this->dnsServers)) {
                $res['dnsServers'] = [];
                $n1 = 0;
                foreach ($this->dnsServers as $item1) {
                    $res['dnsServers'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->expressType) {
            $res['expressType'] = $this->expressType;
        }

        if (null !== $this->gatewayId) {
            $res['gatewayId'] = $this->gatewayId;
        }

        if (null !== $this->groupName) {
            $res['groupName'] = $this->groupName;
        }

        if (null !== $this->healthCheck) {
            $res['healthCheck'] = null !== $this->healthCheck ? $this->healthCheck->toArray($noStream) : $this->healthCheck;
        }

        if (null !== $this->healthStatus) {
            $res['healthStatus'] = $this->healthStatus;
        }

        if (null !== $this->healthyPanicThreshold) {
            $res['healthyPanicThreshold'] = $this->healthyPanicThreshold;
        }

        if (null !== $this->labelDetails) {
            if (\is_array($this->labelDetails)) {
                $res['labelDetails'] = [];
                $n1 = 0;
                foreach ($this->labelDetails as $item1) {
                    $res['labelDetails'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->modelProviderId) {
            $res['modelProviderId'] = $this->modelProviderId;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->namespace) {
            $res['namespace'] = $this->namespace;
        }

        if (null !== $this->outlierDetection) {
            $res['outlierDetection'] = null !== $this->outlierDetection ? $this->outlierDetection->toArray($noStream) : $this->outlierDetection;
        }

        if (null !== $this->outlierEndpoints) {
            if (\is_array($this->outlierEndpoints)) {
                $res['outlierEndpoints'] = [];
                $n1 = 0;
                foreach ($this->outlierEndpoints as $item1) {
                    $res['outlierEndpoints'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->ports) {
            if (\is_array($this->ports)) {
                $res['ports'] = [];
                $n1 = 0;
                foreach ($this->ports as $item1) {
                    $res['ports'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->protocol) {
            $res['protocol'] = $this->protocol;
        }

        if (null !== $this->qualifier) {
            $res['qualifier'] = $this->qualifier;
        }

        if (null !== $this->resourceGroupId) {
            $res['resourceGroupId'] = $this->resourceGroupId;
        }

        if (null !== $this->runtimeDetailErrorCode) {
            $res['runtimeDetailErrorCode'] = $this->runtimeDetailErrorCode;
        }

        if (null !== $this->runtimeDetailStatus) {
            $res['runtimeDetailStatus'] = $this->runtimeDetailStatus;
        }

        if (null !== $this->serviceFQDN) {
            $res['serviceFQDN'] = $this->serviceFQDN;
        }

        if (null !== $this->serviceId) {
            $res['serviceId'] = $this->serviceId;
        }

        if (null !== $this->serviceMetaData) {
            $res['serviceMetaData'] = null !== $this->serviceMetaData ? $this->serviceMetaData->toArray($noStream) : $this->serviceMetaData;
        }

        if (null !== $this->sourceType) {
            $res['sourceType'] = $this->sourceType;
        }

        if (null !== $this->unhealthyEndpoints) {
            if (\is_array($this->unhealthyEndpoints)) {
                $res['unhealthyEndpoints'] = [];
                $n1 = 0;
                foreach ($this->unhealthyEndpoints as $item1) {
                    $res['unhealthyEndpoints'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->updateTimestamp) {
            $res['updateTimestamp'] = $this->updateTimestamp;
        }

        if (null !== $this->useSocks5Proxy) {
            $res['useSocks5Proxy'] = $this->useSocks5Proxy;
        }

        if (null !== $this->versions) {
            if (\is_array($this->versions)) {
                $res['versions'] = [];
                $n1 = 0;
                foreach ($this->versions as $item1) {
                    $res['versions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['addresses'])) {
            if (!empty($map['addresses'])) {
                $model->addresses = [];
                $n1 = 0;
                foreach ($map['addresses'] as $item1) {
                    $model->addresses[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['agentServiceConfig'])) {
            $model->agentServiceConfig = AgentServiceConfig::fromMap($map['agentServiceConfig']);
        }

        if (isset($map['aiServiceConfig'])) {
            $model->aiServiceConfig = AiServiceConfig::fromMap($map['aiServiceConfig']);
        }

        if (isset($map['createTimestamp'])) {
            $model->createTimestamp = $map['createTimestamp'];
        }

        if (isset($map['dnsServers'])) {
            if (!empty($map['dnsServers'])) {
                $model->dnsServers = [];
                $n1 = 0;
                foreach ($map['dnsServers'] as $item1) {
                    $model->dnsServers[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['expressType'])) {
            $model->expressType = $map['expressType'];
        }

        if (isset($map['gatewayId'])) {
            $model->gatewayId = $map['gatewayId'];
        }

        if (isset($map['groupName'])) {
            $model->groupName = $map['groupName'];
        }

        if (isset($map['healthCheck'])) {
            $model->healthCheck = ServiceHealthCheck::fromMap($map['healthCheck']);
        }

        if (isset($map['healthStatus'])) {
            $model->healthStatus = $map['healthStatus'];
        }

        if (isset($map['healthyPanicThreshold'])) {
            $model->healthyPanicThreshold = $map['healthyPanicThreshold'];
        }

        if (isset($map['labelDetails'])) {
            if (!empty($map['labelDetails'])) {
                $model->labelDetails = [];
                $n1 = 0;
                foreach ($map['labelDetails'] as $item1) {
                    $model->labelDetails[$n1] = LabelDetail::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['modelProviderId'])) {
            $model->modelProviderId = $map['modelProviderId'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['namespace'])) {
            $model->namespace = $map['namespace'];
        }

        if (isset($map['outlierDetection'])) {
            $model->outlierDetection = outlierDetection::fromMap($map['outlierDetection']);
        }

        if (isset($map['outlierEndpoints'])) {
            if (!empty($map['outlierEndpoints'])) {
                $model->outlierEndpoints = [];
                $n1 = 0;
                foreach ($map['outlierEndpoints'] as $item1) {
                    $model->outlierEndpoints[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ports'])) {
            if (!empty($map['ports'])) {
                $model->ports = [];
                $n1 = 0;
                foreach ($map['ports'] as $item1) {
                    $model->ports[$n1] = ports::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['protocol'])) {
            $model->protocol = $map['protocol'];
        }

        if (isset($map['qualifier'])) {
            $model->qualifier = $map['qualifier'];
        }

        if (isset($map['resourceGroupId'])) {
            $model->resourceGroupId = $map['resourceGroupId'];
        }

        if (isset($map['runtimeDetailErrorCode'])) {
            $model->runtimeDetailErrorCode = $map['runtimeDetailErrorCode'];
        }

        if (isset($map['runtimeDetailStatus'])) {
            $model->runtimeDetailStatus = $map['runtimeDetailStatus'];
        }

        if (isset($map['serviceFQDN'])) {
            $model->serviceFQDN = $map['serviceFQDN'];
        }

        if (isset($map['serviceId'])) {
            $model->serviceId = $map['serviceId'];
        }

        if (isset($map['serviceMetaData'])) {
            $model->serviceMetaData = serviceMetaData::fromMap($map['serviceMetaData']);
        }

        if (isset($map['sourceType'])) {
            $model->sourceType = $map['sourceType'];
        }

        if (isset($map['unhealthyEndpoints'])) {
            if (!empty($map['unhealthyEndpoints'])) {
                $model->unhealthyEndpoints = [];
                $n1 = 0;
                foreach ($map['unhealthyEndpoints'] as $item1) {
                    $model->unhealthyEndpoints[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['updateTimestamp'])) {
            $model->updateTimestamp = $map['updateTimestamp'];
        }

        if (isset($map['useSocks5Proxy'])) {
            $model->useSocks5Proxy = $map['useSocks5Proxy'];
        }

        if (isset($map['versions'])) {
            if (!empty($map['versions'])) {
                $model->versions = [];
                $n1 = 0;
                foreach ($map['versions'] as $item1) {
                    $model->versions[$n1] = versions::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
