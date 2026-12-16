<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\CreateServiceRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\AgentServiceConfig;
use AlibabaCloud\SDK\APIG\V20240327\Models\AiServiceConfig;
use AlibabaCloud\SDK\APIG\V20240327\Models\CreateServiceRequest\serviceConfigs\validationOptions;

class serviceConfigs extends Model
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
    public $groupName;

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
     * @var string
     */
    public $qualifier;

    /**
     * @var string
     */
    public $sourceId;

    /**
     * @var bool
     */
    public $useSocks5Proxy;

    /**
     * @var validationOptions
     */
    public $validationOptions;
    protected $_name = [
        'addresses' => 'addresses',
        'agentServiceConfig' => 'agentServiceConfig',
        'aiServiceConfig' => 'aiServiceConfig',
        'dnsServers' => 'dnsServers',
        'expressType' => 'expressType',
        'groupName' => 'groupName',
        'modelProviderId' => 'modelProviderId',
        'name' => 'name',
        'namespace' => 'namespace',
        'qualifier' => 'qualifier',
        'sourceId' => 'sourceId',
        'useSocks5Proxy' => 'useSocks5Proxy',
        'validationOptions' => 'validationOptions',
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
        if (null !== $this->validationOptions) {
            $this->validationOptions->validate();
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

        if (null !== $this->groupName) {
            $res['groupName'] = $this->groupName;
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

        if (null !== $this->qualifier) {
            $res['qualifier'] = $this->qualifier;
        }

        if (null !== $this->sourceId) {
            $res['sourceId'] = $this->sourceId;
        }

        if (null !== $this->useSocks5Proxy) {
            $res['useSocks5Proxy'] = $this->useSocks5Proxy;
        }

        if (null !== $this->validationOptions) {
            $res['validationOptions'] = null !== $this->validationOptions ? $this->validationOptions->toArray($noStream) : $this->validationOptions;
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

        if (isset($map['groupName'])) {
            $model->groupName = $map['groupName'];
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

        if (isset($map['qualifier'])) {
            $model->qualifier = $map['qualifier'];
        }

        if (isset($map['sourceId'])) {
            $model->sourceId = $map['sourceId'];
        }

        if (isset($map['useSocks5Proxy'])) {
            $model->useSocks5Proxy = $map['useSocks5Proxy'];
        }

        if (isset($map['validationOptions'])) {
            $model->validationOptions = validationOptions::fromMap($map['validationOptions']);
        }

        return $model;
    }
}
