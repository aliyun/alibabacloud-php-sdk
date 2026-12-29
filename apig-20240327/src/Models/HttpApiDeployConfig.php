<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\HttpApiDeployConfig\customDomainInfos;
use AlibabaCloud\SDK\APIG\V20240327\Models\HttpApiDeployConfig\dfpConfig;
use AlibabaCloud\SDK\APIG\V20240327\Models\HttpApiDeployConfig\envDomainInfos;
use AlibabaCloud\SDK\APIG\V20240327\Models\HttpApiDeployConfig\serviceConfigs;
use AlibabaCloud\SDK\APIG\V20240327\Models\HttpApiDeployConfig\subDomains;

class HttpApiDeployConfig extends Model
{
    /**
     * @var string
     */
    public $aiAutoRouterSubtype;

    /**
     * @var bool
     */
    public $autoDeploy;

    /**
     * @var string
     */
    public $backendScene;

    /**
     * @var string[]
     */
    public $builtinRouteNames;

    /**
     * @var string[]
     */
    public $customDomainIds;

    /**
     * @var customDomainInfos[]
     */
    public $customDomainInfos;

    /**
     * @var dfpConfig
     */
    public $dfpConfig;

    /**
     * @var bool
     */
    public $enableSystemModels;

    /**
     * @var string[]
     */
    public $envDomainIds;

    /**
     * @var envDomainInfos[]
     */
    public $envDomainInfos;

    /**
     * @var string
     */
    public $environmentId;

    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var GatewayInfo
     */
    public $gatewayInfo;

    /**
     * @var string
     */
    public $gatewayType;

    /**
     * @var HttpApiMockContract
     */
    public $mock;

    /**
     * @var HttpApiPolicyConfigs[]
     */
    public $policyConfigs;

    /**
     * @var string
     */
    public $restApiRouteMode;

    /**
     * @var Backend
     */
    public $routeBackend;

    /**
     * @var serviceConfigs[]
     */
    public $serviceConfigs;

    /**
     * @var subDomains[]
     */
    public $subDomains;

    /**
     * @var string[]
     */
    public $systemModelTiers;

    /**
     * @var TaskDifficultyRouting
     */
    public $taskDifficultyRouting;

    /**
     * @var TaskScenarioRouting
     */
    public $taskScenarioRouting;
    protected $_name = [
        'aiAutoRouterSubtype' => 'aiAutoRouterSubtype',
        'autoDeploy' => 'autoDeploy',
        'backendScene' => 'backendScene',
        'builtinRouteNames' => 'builtinRouteNames',
        'customDomainIds' => 'customDomainIds',
        'customDomainInfos' => 'customDomainInfos',
        'dfpConfig' => 'dfpConfig',
        'enableSystemModels' => 'enableSystemModels',
        'envDomainIds' => 'envDomainIds',
        'envDomainInfos' => 'envDomainInfos',
        'environmentId' => 'environmentId',
        'gatewayId' => 'gatewayId',
        'gatewayInfo' => 'gatewayInfo',
        'gatewayType' => 'gatewayType',
        'mock' => 'mock',
        'policyConfigs' => 'policyConfigs',
        'restApiRouteMode' => 'restApiRouteMode',
        'routeBackend' => 'routeBackend',
        'serviceConfigs' => 'serviceConfigs',
        'subDomains' => 'subDomains',
        'systemModelTiers' => 'systemModelTiers',
        'taskDifficultyRouting' => 'taskDifficultyRouting',
        'taskScenarioRouting' => 'taskScenarioRouting',
    ];

    public function validate()
    {
        if (\is_array($this->builtinRouteNames)) {
            Model::validateArray($this->builtinRouteNames);
        }
        if (\is_array($this->customDomainIds)) {
            Model::validateArray($this->customDomainIds);
        }
        if (\is_array($this->customDomainInfos)) {
            Model::validateArray($this->customDomainInfos);
        }
        if (null !== $this->dfpConfig) {
            $this->dfpConfig->validate();
        }
        if (\is_array($this->envDomainIds)) {
            Model::validateArray($this->envDomainIds);
        }
        if (\is_array($this->envDomainInfos)) {
            Model::validateArray($this->envDomainInfos);
        }
        if (null !== $this->gatewayInfo) {
            $this->gatewayInfo->validate();
        }
        if (null !== $this->mock) {
            $this->mock->validate();
        }
        if (\is_array($this->policyConfigs)) {
            Model::validateArray($this->policyConfigs);
        }
        if (null !== $this->routeBackend) {
            $this->routeBackend->validate();
        }
        if (\is_array($this->serviceConfigs)) {
            Model::validateArray($this->serviceConfigs);
        }
        if (\is_array($this->subDomains)) {
            Model::validateArray($this->subDomains);
        }
        if (\is_array($this->systemModelTiers)) {
            Model::validateArray($this->systemModelTiers);
        }
        if (null !== $this->taskDifficultyRouting) {
            $this->taskDifficultyRouting->validate();
        }
        if (null !== $this->taskScenarioRouting) {
            $this->taskScenarioRouting->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aiAutoRouterSubtype) {
            $res['aiAutoRouterSubtype'] = $this->aiAutoRouterSubtype;
        }

        if (null !== $this->autoDeploy) {
            $res['autoDeploy'] = $this->autoDeploy;
        }

        if (null !== $this->backendScene) {
            $res['backendScene'] = $this->backendScene;
        }

        if (null !== $this->builtinRouteNames) {
            if (\is_array($this->builtinRouteNames)) {
                $res['builtinRouteNames'] = [];
                $n1 = 0;
                foreach ($this->builtinRouteNames as $item1) {
                    $res['builtinRouteNames'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->customDomainIds) {
            if (\is_array($this->customDomainIds)) {
                $res['customDomainIds'] = [];
                $n1 = 0;
                foreach ($this->customDomainIds as $item1) {
                    $res['customDomainIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->customDomainInfos) {
            if (\is_array($this->customDomainInfos)) {
                $res['customDomainInfos'] = [];
                $n1 = 0;
                foreach ($this->customDomainInfos as $item1) {
                    $res['customDomainInfos'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->dfpConfig) {
            $res['dfpConfig'] = null !== $this->dfpConfig ? $this->dfpConfig->toArray($noStream) : $this->dfpConfig;
        }

        if (null !== $this->enableSystemModels) {
            $res['enableSystemModels'] = $this->enableSystemModels;
        }

        if (null !== $this->envDomainIds) {
            if (\is_array($this->envDomainIds)) {
                $res['envDomainIds'] = [];
                $n1 = 0;
                foreach ($this->envDomainIds as $item1) {
                    $res['envDomainIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->envDomainInfos) {
            if (\is_array($this->envDomainInfos)) {
                $res['envDomainInfos'] = [];
                $n1 = 0;
                foreach ($this->envDomainInfos as $item1) {
                    $res['envDomainInfos'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->environmentId) {
            $res['environmentId'] = $this->environmentId;
        }

        if (null !== $this->gatewayId) {
            $res['gatewayId'] = $this->gatewayId;
        }

        if (null !== $this->gatewayInfo) {
            $res['gatewayInfo'] = null !== $this->gatewayInfo ? $this->gatewayInfo->toArray($noStream) : $this->gatewayInfo;
        }

        if (null !== $this->gatewayType) {
            $res['gatewayType'] = $this->gatewayType;
        }

        if (null !== $this->mock) {
            $res['mock'] = null !== $this->mock ? $this->mock->toArray($noStream) : $this->mock;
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

        if (null !== $this->restApiRouteMode) {
            $res['restApiRouteMode'] = $this->restApiRouteMode;
        }

        if (null !== $this->routeBackend) {
            $res['routeBackend'] = null !== $this->routeBackend ? $this->routeBackend->toArray($noStream) : $this->routeBackend;
        }

        if (null !== $this->serviceConfigs) {
            if (\is_array($this->serviceConfigs)) {
                $res['serviceConfigs'] = [];
                $n1 = 0;
                foreach ($this->serviceConfigs as $item1) {
                    $res['serviceConfigs'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->subDomains) {
            if (\is_array($this->subDomains)) {
                $res['subDomains'] = [];
                $n1 = 0;
                foreach ($this->subDomains as $item1) {
                    $res['subDomains'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->systemModelTiers) {
            if (\is_array($this->systemModelTiers)) {
                $res['systemModelTiers'] = [];
                $n1 = 0;
                foreach ($this->systemModelTiers as $item1) {
                    $res['systemModelTiers'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->taskDifficultyRouting) {
            $res['taskDifficultyRouting'] = null !== $this->taskDifficultyRouting ? $this->taskDifficultyRouting->toArray($noStream) : $this->taskDifficultyRouting;
        }

        if (null !== $this->taskScenarioRouting) {
            $res['taskScenarioRouting'] = null !== $this->taskScenarioRouting ? $this->taskScenarioRouting->toArray($noStream) : $this->taskScenarioRouting;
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
        if (isset($map['aiAutoRouterSubtype'])) {
            $model->aiAutoRouterSubtype = $map['aiAutoRouterSubtype'];
        }

        if (isset($map['autoDeploy'])) {
            $model->autoDeploy = $map['autoDeploy'];
        }

        if (isset($map['backendScene'])) {
            $model->backendScene = $map['backendScene'];
        }

        if (isset($map['builtinRouteNames'])) {
            if (!empty($map['builtinRouteNames'])) {
                $model->builtinRouteNames = [];
                $n1 = 0;
                foreach ($map['builtinRouteNames'] as $item1) {
                    $model->builtinRouteNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['customDomainIds'])) {
            if (!empty($map['customDomainIds'])) {
                $model->customDomainIds = [];
                $n1 = 0;
                foreach ($map['customDomainIds'] as $item1) {
                    $model->customDomainIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['customDomainInfos'])) {
            if (!empty($map['customDomainInfos'])) {
                $model->customDomainInfos = [];
                $n1 = 0;
                foreach ($map['customDomainInfos'] as $item1) {
                    $model->customDomainInfos[$n1] = customDomainInfos::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['dfpConfig'])) {
            $model->dfpConfig = dfpConfig::fromMap($map['dfpConfig']);
        }

        if (isset($map['enableSystemModels'])) {
            $model->enableSystemModels = $map['enableSystemModels'];
        }

        if (isset($map['envDomainIds'])) {
            if (!empty($map['envDomainIds'])) {
                $model->envDomainIds = [];
                $n1 = 0;
                foreach ($map['envDomainIds'] as $item1) {
                    $model->envDomainIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['envDomainInfos'])) {
            if (!empty($map['envDomainInfos'])) {
                $model->envDomainInfos = [];
                $n1 = 0;
                foreach ($map['envDomainInfos'] as $item1) {
                    $model->envDomainInfos[$n1] = envDomainInfos::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['environmentId'])) {
            $model->environmentId = $map['environmentId'];
        }

        if (isset($map['gatewayId'])) {
            $model->gatewayId = $map['gatewayId'];
        }

        if (isset($map['gatewayInfo'])) {
            $model->gatewayInfo = GatewayInfo::fromMap($map['gatewayInfo']);
        }

        if (isset($map['gatewayType'])) {
            $model->gatewayType = $map['gatewayType'];
        }

        if (isset($map['mock'])) {
            $model->mock = HttpApiMockContract::fromMap($map['mock']);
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

        if (isset($map['restApiRouteMode'])) {
            $model->restApiRouteMode = $map['restApiRouteMode'];
        }

        if (isset($map['routeBackend'])) {
            $model->routeBackend = Backend::fromMap($map['routeBackend']);
        }

        if (isset($map['serviceConfigs'])) {
            if (!empty($map['serviceConfigs'])) {
                $model->serviceConfigs = [];
                $n1 = 0;
                foreach ($map['serviceConfigs'] as $item1) {
                    $model->serviceConfigs[$n1] = serviceConfigs::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['subDomains'])) {
            if (!empty($map['subDomains'])) {
                $model->subDomains = [];
                $n1 = 0;
                foreach ($map['subDomains'] as $item1) {
                    $model->subDomains[$n1] = subDomains::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['systemModelTiers'])) {
            if (!empty($map['systemModelTiers'])) {
                $model->systemModelTiers = [];
                $n1 = 0;
                foreach ($map['systemModelTiers'] as $item1) {
                    $model->systemModelTiers[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['taskDifficultyRouting'])) {
            $model->taskDifficultyRouting = TaskDifficultyRouting::fromMap($map['taskDifficultyRouting']);
        }

        if (isset($map['taskScenarioRouting'])) {
            $model->taskScenarioRouting = TaskScenarioRouting::fromMap($map['taskScenarioRouting']);
        }

        return $model;
    }
}
