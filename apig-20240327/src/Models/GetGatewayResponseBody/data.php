<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\GatewayNetworkAccessOperation;
use AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayResponseBody\data\environments;
use AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayResponseBody\data\gatewayOperation;
use AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayResponseBody\data\loadBalancers;
use AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayResponseBody\data\maintenancePeriod;
use AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayResponseBody\data\networkAccessConfig;
use AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayResponseBody\data\privateLink;
use AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayResponseBody\data\securityGroup;
use AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayResponseBody\data\tags;
use AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayResponseBody\data\vpc;
use AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayResponseBody\data\vSwitch;
use AlibabaCloud\SDK\APIG\V20240327\Models\GetGatewayResponseBody\data\zones;
use AlibabaCloud\SDK\APIG\V20240327\Models\SubDomainInfo;

class data extends Model
{
    /**
     * @var string
     */
    public $chargeType;

    /**
     * @var string
     */
    public $createFrom;

    /**
     * @var int
     */
    public $createTimestamp;

    /**
     * @var bool
     */
    public $elasticEnabled;

    /**
     * @var environments[]
     */
    public $environments;

    /**
     * @var int
     */
    public $expireTimestamp;

    /**
     * @var string
     */
    public $gatewayEdition;

    /**
     * @var string
     */
    public $gatewayId;

    /**
     * @var string
     */
    public $gatewayMode;

    /**
     * @var gatewayOperation
     */
    public $gatewayOperation;

    /**
     * @var string
     */
    public $gatewayType;

    /**
     * @var string
     */
    public $isp;

    /**
     * @var loadBalancers[]
     */
    public $loadBalancers;

    /**
     * @var maintenancePeriod
     */
    public $maintenancePeriod;

    /**
     * @var string
     */
    public $modelCardDefaultCurrency;

    /**
     * @var bool
     */
    public $modelCardDualCurrencyPricingEnabled;

    /**
     * @var string
     */
    public $name;

    /**
     * @var networkAccessConfig
     */
    public $networkAccessConfig;

    /**
     * @var bool
     */
    public $networkAccessMutationEnabled;

    /**
     * @var GatewayNetworkAccessOperation
     */
    public $networkAccessOperation;

    /**
     * @var privateLink
     */
    public $privateLink;

    /**
     * @var string
     */
    public $replicas;

    /**
     * @var string
     */
    public $resourceGroupId;

    /**
     * @var securityGroup
     */
    public $securityGroup;

    /**
     * @var string
     */
    public $spec;

    /**
     * @var string
     */
    public $status;

    /**
     * @var SubDomainInfo[]
     */
    public $subDomainInfos;

    /**
     * @var tags[]
     */
    public $tags;

    /**
     * @var string
     */
    public $targetVersion;

    /**
     * @var string
     */
    public $tenantId;

    /**
     * @var int
     */
    public $updateTimestamp;

    /**
     * @var vSwitch
     */
    public $vSwitch;

    /**
     * @var string
     */
    public $version;

    /**
     * @var vpc
     */
    public $vpc;

    /**
     * @var zones[]
     */
    public $zones;
    protected $_name = [
        'chargeType' => 'chargeType',
        'createFrom' => 'createFrom',
        'createTimestamp' => 'createTimestamp',
        'elasticEnabled' => 'elasticEnabled',
        'environments' => 'environments',
        'expireTimestamp' => 'expireTimestamp',
        'gatewayEdition' => 'gatewayEdition',
        'gatewayId' => 'gatewayId',
        'gatewayMode' => 'gatewayMode',
        'gatewayOperation' => 'gatewayOperation',
        'gatewayType' => 'gatewayType',
        'isp' => 'isp',
        'loadBalancers' => 'loadBalancers',
        'maintenancePeriod' => 'maintenancePeriod',
        'modelCardDefaultCurrency' => 'modelCardDefaultCurrency',
        'modelCardDualCurrencyPricingEnabled' => 'modelCardDualCurrencyPricingEnabled',
        'name' => 'name',
        'networkAccessConfig' => 'networkAccessConfig',
        'networkAccessMutationEnabled' => 'networkAccessMutationEnabled',
        'networkAccessOperation' => 'networkAccessOperation',
        'privateLink' => 'privateLink',
        'replicas' => 'replicas',
        'resourceGroupId' => 'resourceGroupId',
        'securityGroup' => 'securityGroup',
        'spec' => 'spec',
        'status' => 'status',
        'subDomainInfos' => 'subDomainInfos',
        'tags' => 'tags',
        'targetVersion' => 'targetVersion',
        'tenantId' => 'tenantId',
        'updateTimestamp' => 'updateTimestamp',
        'vSwitch' => 'vSwitch',
        'version' => 'version',
        'vpc' => 'vpc',
        'zones' => 'zones',
    ];

    public function validate()
    {
        if (\is_array($this->environments)) {
            Model::validateArray($this->environments);
        }
        if (null !== $this->gatewayOperation) {
            $this->gatewayOperation->validate();
        }
        if (\is_array($this->loadBalancers)) {
            Model::validateArray($this->loadBalancers);
        }
        if (null !== $this->maintenancePeriod) {
            $this->maintenancePeriod->validate();
        }
        if (null !== $this->networkAccessConfig) {
            $this->networkAccessConfig->validate();
        }
        if (null !== $this->networkAccessOperation) {
            $this->networkAccessOperation->validate();
        }
        if (null !== $this->privateLink) {
            $this->privateLink->validate();
        }
        if (null !== $this->securityGroup) {
            $this->securityGroup->validate();
        }
        if (\is_array($this->subDomainInfos)) {
            Model::validateArray($this->subDomainInfos);
        }
        if (\is_array($this->tags)) {
            Model::validateArray($this->tags);
        }
        if (null !== $this->vSwitch) {
            $this->vSwitch->validate();
        }
        if (null !== $this->vpc) {
            $this->vpc->validate();
        }
        if (\is_array($this->zones)) {
            Model::validateArray($this->zones);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->chargeType) {
            $res['chargeType'] = $this->chargeType;
        }

        if (null !== $this->createFrom) {
            $res['createFrom'] = $this->createFrom;
        }

        if (null !== $this->createTimestamp) {
            $res['createTimestamp'] = $this->createTimestamp;
        }

        if (null !== $this->elasticEnabled) {
            $res['elasticEnabled'] = $this->elasticEnabled;
        }

        if (null !== $this->environments) {
            if (\is_array($this->environments)) {
                $res['environments'] = [];
                $n1 = 0;
                foreach ($this->environments as $item1) {
                    $res['environments'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->expireTimestamp) {
            $res['expireTimestamp'] = $this->expireTimestamp;
        }

        if (null !== $this->gatewayEdition) {
            $res['gatewayEdition'] = $this->gatewayEdition;
        }

        if (null !== $this->gatewayId) {
            $res['gatewayId'] = $this->gatewayId;
        }

        if (null !== $this->gatewayMode) {
            $res['gatewayMode'] = $this->gatewayMode;
        }

        if (null !== $this->gatewayOperation) {
            $res['gatewayOperation'] = null !== $this->gatewayOperation ? $this->gatewayOperation->toArray($noStream) : $this->gatewayOperation;
        }

        if (null !== $this->gatewayType) {
            $res['gatewayType'] = $this->gatewayType;
        }

        if (null !== $this->isp) {
            $res['isp'] = $this->isp;
        }

        if (null !== $this->loadBalancers) {
            if (\is_array($this->loadBalancers)) {
                $res['loadBalancers'] = [];
                $n1 = 0;
                foreach ($this->loadBalancers as $item1) {
                    $res['loadBalancers'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->maintenancePeriod) {
            $res['maintenancePeriod'] = null !== $this->maintenancePeriod ? $this->maintenancePeriod->toArray($noStream) : $this->maintenancePeriod;
        }

        if (null !== $this->modelCardDefaultCurrency) {
            $res['modelCardDefaultCurrency'] = $this->modelCardDefaultCurrency;
        }

        if (null !== $this->modelCardDualCurrencyPricingEnabled) {
            $res['modelCardDualCurrencyPricingEnabled'] = $this->modelCardDualCurrencyPricingEnabled;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->networkAccessConfig) {
            $res['networkAccessConfig'] = null !== $this->networkAccessConfig ? $this->networkAccessConfig->toArray($noStream) : $this->networkAccessConfig;
        }

        if (null !== $this->networkAccessMutationEnabled) {
            $res['networkAccessMutationEnabled'] = $this->networkAccessMutationEnabled;
        }

        if (null !== $this->networkAccessOperation) {
            $res['networkAccessOperation'] = null !== $this->networkAccessOperation ? $this->networkAccessOperation->toArray($noStream) : $this->networkAccessOperation;
        }

        if (null !== $this->privateLink) {
            $res['privateLink'] = null !== $this->privateLink ? $this->privateLink->toArray($noStream) : $this->privateLink;
        }

        if (null !== $this->replicas) {
            $res['replicas'] = $this->replicas;
        }

        if (null !== $this->resourceGroupId) {
            $res['resourceGroupId'] = $this->resourceGroupId;
        }

        if (null !== $this->securityGroup) {
            $res['securityGroup'] = null !== $this->securityGroup ? $this->securityGroup->toArray($noStream) : $this->securityGroup;
        }

        if (null !== $this->spec) {
            $res['spec'] = $this->spec;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->subDomainInfos) {
            if (\is_array($this->subDomainInfos)) {
                $res['subDomainInfos'] = [];
                $n1 = 0;
                foreach ($this->subDomainInfos as $item1) {
                    $res['subDomainInfos'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->tags) {
            if (\is_array($this->tags)) {
                $res['tags'] = [];
                $n1 = 0;
                foreach ($this->tags as $item1) {
                    $res['tags'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->targetVersion) {
            $res['targetVersion'] = $this->targetVersion;
        }

        if (null !== $this->tenantId) {
            $res['tenantId'] = $this->tenantId;
        }

        if (null !== $this->updateTimestamp) {
            $res['updateTimestamp'] = $this->updateTimestamp;
        }

        if (null !== $this->vSwitch) {
            $res['vSwitch'] = null !== $this->vSwitch ? $this->vSwitch->toArray($noStream) : $this->vSwitch;
        }

        if (null !== $this->version) {
            $res['version'] = $this->version;
        }

        if (null !== $this->vpc) {
            $res['vpc'] = null !== $this->vpc ? $this->vpc->toArray($noStream) : $this->vpc;
        }

        if (null !== $this->zones) {
            if (\is_array($this->zones)) {
                $res['zones'] = [];
                $n1 = 0;
                foreach ($this->zones as $item1) {
                    $res['zones'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['chargeType'])) {
            $model->chargeType = $map['chargeType'];
        }

        if (isset($map['createFrom'])) {
            $model->createFrom = $map['createFrom'];
        }

        if (isset($map['createTimestamp'])) {
            $model->createTimestamp = $map['createTimestamp'];
        }

        if (isset($map['elasticEnabled'])) {
            $model->elasticEnabled = $map['elasticEnabled'];
        }

        if (isset($map['environments'])) {
            if (!empty($map['environments'])) {
                $model->environments = [];
                $n1 = 0;
                foreach ($map['environments'] as $item1) {
                    $model->environments[$n1] = environments::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['expireTimestamp'])) {
            $model->expireTimestamp = $map['expireTimestamp'];
        }

        if (isset($map['gatewayEdition'])) {
            $model->gatewayEdition = $map['gatewayEdition'];
        }

        if (isset($map['gatewayId'])) {
            $model->gatewayId = $map['gatewayId'];
        }

        if (isset($map['gatewayMode'])) {
            $model->gatewayMode = $map['gatewayMode'];
        }

        if (isset($map['gatewayOperation'])) {
            $model->gatewayOperation = gatewayOperation::fromMap($map['gatewayOperation']);
        }

        if (isset($map['gatewayType'])) {
            $model->gatewayType = $map['gatewayType'];
        }

        if (isset($map['isp'])) {
            $model->isp = $map['isp'];
        }

        if (isset($map['loadBalancers'])) {
            if (!empty($map['loadBalancers'])) {
                $model->loadBalancers = [];
                $n1 = 0;
                foreach ($map['loadBalancers'] as $item1) {
                    $model->loadBalancers[$n1] = loadBalancers::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['maintenancePeriod'])) {
            $model->maintenancePeriod = maintenancePeriod::fromMap($map['maintenancePeriod']);
        }

        if (isset($map['modelCardDefaultCurrency'])) {
            $model->modelCardDefaultCurrency = $map['modelCardDefaultCurrency'];
        }

        if (isset($map['modelCardDualCurrencyPricingEnabled'])) {
            $model->modelCardDualCurrencyPricingEnabled = $map['modelCardDualCurrencyPricingEnabled'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['networkAccessConfig'])) {
            $model->networkAccessConfig = networkAccessConfig::fromMap($map['networkAccessConfig']);
        }

        if (isset($map['networkAccessMutationEnabled'])) {
            $model->networkAccessMutationEnabled = $map['networkAccessMutationEnabled'];
        }

        if (isset($map['networkAccessOperation'])) {
            $model->networkAccessOperation = GatewayNetworkAccessOperation::fromMap($map['networkAccessOperation']);
        }

        if (isset($map['privateLink'])) {
            $model->privateLink = privateLink::fromMap($map['privateLink']);
        }

        if (isset($map['replicas'])) {
            $model->replicas = $map['replicas'];
        }

        if (isset($map['resourceGroupId'])) {
            $model->resourceGroupId = $map['resourceGroupId'];
        }

        if (isset($map['securityGroup'])) {
            $model->securityGroup = securityGroup::fromMap($map['securityGroup']);
        }

        if (isset($map['spec'])) {
            $model->spec = $map['spec'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['subDomainInfos'])) {
            if (!empty($map['subDomainInfos'])) {
                $model->subDomainInfos = [];
                $n1 = 0;
                foreach ($map['subDomainInfos'] as $item1) {
                    $model->subDomainInfos[$n1] = SubDomainInfo::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['tags'])) {
            if (!empty($map['tags'])) {
                $model->tags = [];
                $n1 = 0;
                foreach ($map['tags'] as $item1) {
                    $model->tags[$n1] = tags::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['targetVersion'])) {
            $model->targetVersion = $map['targetVersion'];
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        if (isset($map['updateTimestamp'])) {
            $model->updateTimestamp = $map['updateTimestamp'];
        }

        if (isset($map['vSwitch'])) {
            $model->vSwitch = vSwitch::fromMap($map['vSwitch']);
        }

        if (isset($map['version'])) {
            $model->version = $map['version'];
        }

        if (isset($map['vpc'])) {
            $model->vpc = vpc::fromMap($map['vpc']);
        }

        if (isset($map['zones'])) {
            if (!empty($map['zones'])) {
                $model->zones = [];
                $n1 = 0;
                foreach ($map['zones'] as $item1) {
                    $model->zones[$n1] = zones::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
