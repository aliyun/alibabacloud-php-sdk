<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\HttpRoute\dfpConfig;
use AlibabaCloud\SDK\APIG\V20240327\Models\HttpRoute\domainInfos;
use AlibabaCloud\SDK\APIG\V20240327\Models\HttpRoute\environmentInfo;
use AlibabaCloud\SDK\APIG\V20240327\Models\HttpRoute\mcpServerInfo;

class HttpRoute extends Model
{
    /**
     * @var Backend
     */
    public $backend;

    /**
     * @var string
     */
    public $builtin;

    /**
     * @var int
     */
    public $createTimestamp;

    /**
     * @var string
     */
    public $deployErrorMessage;

    /**
     * @var string
     */
    public $deployStatus;

    /**
     * @var string
     */
    public $description;

    /**
     * @var dfpConfig
     */
    public $dfpConfig;

    /**
     * @var domainInfos[]
     */
    public $domainInfos;

    /**
     * @var environmentInfo
     */
    public $environmentInfo;

    /**
     * @var string[]
     */
    public $gatewayStatus;

    /**
     * @var HttpRouteMatch
     */
    public $match;

    /**
     * @var mcpServerInfo
     */
    public $mcpServerInfo;

    /**
     * @var string
     */
    public $name;

    /**
     * @var HttpApiPolicyConfigs[]
     */
    public $policyConfigs;

    /**
     * @var string
     */
    public $policyRevision;

    /**
     * @var string
     */
    public $routeId;

    /**
     * @var int
     */
    public $updateTimestamp;
    protected $_name = [
        'backend' => 'backend',
        'builtin' => 'builtin',
        'createTimestamp' => 'createTimestamp',
        'deployErrorMessage' => 'deployErrorMessage',
        'deployStatus' => 'deployStatus',
        'description' => 'description',
        'dfpConfig' => 'dfpConfig',
        'domainInfos' => 'domainInfos',
        'environmentInfo' => 'environmentInfo',
        'gatewayStatus' => 'gatewayStatus',
        'match' => 'match',
        'mcpServerInfo' => 'mcpServerInfo',
        'name' => 'name',
        'policyConfigs' => 'policyConfigs',
        'policyRevision' => 'policyRevision',
        'routeId' => 'routeId',
        'updateTimestamp' => 'updateTimestamp',
    ];

    public function validate()
    {
        if (null !== $this->backend) {
            $this->backend->validate();
        }
        if (null !== $this->dfpConfig) {
            $this->dfpConfig->validate();
        }
        if (\is_array($this->domainInfos)) {
            Model::validateArray($this->domainInfos);
        }
        if (null !== $this->environmentInfo) {
            $this->environmentInfo->validate();
        }
        if (\is_array($this->gatewayStatus)) {
            Model::validateArray($this->gatewayStatus);
        }
        if (null !== $this->match) {
            $this->match->validate();
        }
        if (null !== $this->mcpServerInfo) {
            $this->mcpServerInfo->validate();
        }
        if (\is_array($this->policyConfigs)) {
            Model::validateArray($this->policyConfigs);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->backend) {
            $res['backend'] = null !== $this->backend ? $this->backend->toArray($noStream) : $this->backend;
        }

        if (null !== $this->builtin) {
            $res['builtin'] = $this->builtin;
        }

        if (null !== $this->createTimestamp) {
            $res['createTimestamp'] = $this->createTimestamp;
        }

        if (null !== $this->deployErrorMessage) {
            $res['deployErrorMessage'] = $this->deployErrorMessage;
        }

        if (null !== $this->deployStatus) {
            $res['deployStatus'] = $this->deployStatus;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->dfpConfig) {
            $res['dfpConfig'] = null !== $this->dfpConfig ? $this->dfpConfig->toArray($noStream) : $this->dfpConfig;
        }

        if (null !== $this->domainInfos) {
            if (\is_array($this->domainInfos)) {
                $res['domainInfos'] = [];
                $n1 = 0;
                foreach ($this->domainInfos as $item1) {
                    $res['domainInfos'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->environmentInfo) {
            $res['environmentInfo'] = null !== $this->environmentInfo ? $this->environmentInfo->toArray($noStream) : $this->environmentInfo;
        }

        if (null !== $this->gatewayStatus) {
            if (\is_array($this->gatewayStatus)) {
                $res['gatewayStatus'] = [];
                foreach ($this->gatewayStatus as $key1 => $value1) {
                    $res['gatewayStatus'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->match) {
            $res['match'] = null !== $this->match ? $this->match->toArray($noStream) : $this->match;
        }

        if (null !== $this->mcpServerInfo) {
            $res['mcpServerInfo'] = null !== $this->mcpServerInfo ? $this->mcpServerInfo->toArray($noStream) : $this->mcpServerInfo;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->policyConfigs) {
            if (\is_array($this->policyConfigs)) {
                $res['policyConfigs'] = [];
                $n1 = 0;
                foreach ($this->policyConfigs as $item1) {
                    $res['policyConfigs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->policyRevision) {
            $res['policyRevision'] = $this->policyRevision;
        }

        if (null !== $this->routeId) {
            $res['routeId'] = $this->routeId;
        }

        if (null !== $this->updateTimestamp) {
            $res['updateTimestamp'] = $this->updateTimestamp;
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
        if (isset($map['backend'])) {
            $model->backend = Backend::fromMap($map['backend']);
        }

        if (isset($map['builtin'])) {
            $model->builtin = $map['builtin'];
        }

        if (isset($map['createTimestamp'])) {
            $model->createTimestamp = $map['createTimestamp'];
        }

        if (isset($map['deployErrorMessage'])) {
            $model->deployErrorMessage = $map['deployErrorMessage'];
        }

        if (isset($map['deployStatus'])) {
            $model->deployStatus = $map['deployStatus'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['dfpConfig'])) {
            $model->dfpConfig = dfpConfig::fromMap($map['dfpConfig']);
        }

        if (isset($map['domainInfos'])) {
            if (!empty($map['domainInfos'])) {
                $model->domainInfos = [];
                $n1 = 0;
                foreach ($map['domainInfos'] as $item1) {
                    $model->domainInfos[$n1] = domainInfos::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['environmentInfo'])) {
            $model->environmentInfo = environmentInfo::fromMap($map['environmentInfo']);
        }

        if (isset($map['gatewayStatus'])) {
            if (!empty($map['gatewayStatus'])) {
                $model->gatewayStatus = [];
                foreach ($map['gatewayStatus'] as $key1 => $value1) {
                    $model->gatewayStatus[$key1] = $value1;
                }
            }
        }

        if (isset($map['match'])) {
            $model->match = HttpRouteMatch::fromMap($map['match']);
        }

        if (isset($map['mcpServerInfo'])) {
            $model->mcpServerInfo = mcpServerInfo::fromMap($map['mcpServerInfo']);
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['policyConfigs'])) {
            if (!empty($map['policyConfigs'])) {
                $model->policyConfigs = [];
                $n1 = 0;
                foreach ($map['policyConfigs'] as $item1) {
                    $model->policyConfigs[$n1] = HttpApiPolicyConfigs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['policyRevision'])) {
            $model->policyRevision = $map['policyRevision'];
        }

        if (isset($map['routeId'])) {
            $model->routeId = $map['routeId'];
        }

        if (isset($map['updateTimestamp'])) {
            $model->updateTimestamp = $map['updateTimestamp'];
        }

        return $model;
    }
}
