<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardb\V20170801\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Polardb\V20170801\Models\CreateApplicationRequest\agenticDBBranchSpec;
use AlibabaCloud\SDK\Polardb\V20170801\Models\CreateApplicationRequest\components;
use AlibabaCloud\SDK\Polardb\V20170801\Models\CreateApplicationRequest\dnatEntries;
use AlibabaCloud\SDK\Polardb\V20170801\Models\CreateApplicationRequest\endpoints;
use AlibabaCloud\SDK\Polardb\V20170801\Models\CreateApplicationRequest\knowledgeApplicationSpec;
use AlibabaCloud\SDK\Polardb\V20170801\Models\CreateApplicationRequest\memApplicationSpec;
use AlibabaCloud\SDK\Polardb\V20170801\Models\CreateApplicationRequest\parameters;
use AlibabaCloud\SDK\Polardb\V20170801\Models\CreateApplicationRequest\storages;
use AlibabaCloud\SDK\Polardb\V20170801\Models\CreateApplicationRequest\tag;

class CreateApplicationRequest extends Model
{
    /**
     * @var string
     */
    public $AIDBClusterId;

    /**
     * @var agenticDBBranchSpec
     */
    public $agenticDBBranchSpec;

    /**
     * @var string
     */
    public $agenticDBClusterId;

    /**
     * @var string
     */
    public $applicationType;

    /**
     * @var string
     */
    public $architecture;

    /**
     * @var string
     */
    public $authProvider;

    /**
     * @var string
     */
    public $authProviderConfig;

    /**
     * @var bool
     */
    public $autoAllocatePublicEip;

    /**
     * @var bool
     */
    public $autoCreatePolarFs;

    /**
     * @var bool
     */
    public $autoRenew;

    /**
     * @var bool
     */
    public $autoUseCoupon;

    /**
     * @var components[]
     */
    public $components;

    /**
     * @var string
     */
    public $DBClusterId;

    /**
     * @var string
     */
    public $description;

    /**
     * @var dnatEntries[]
     */
    public $dnatEntries;

    /**
     * @var string
     */
    public $dnatIpAddress;

    /**
     * @var bool
     */
    public $dryRun;

    /**
     * @var endpoints[]
     */
    public $endpoints;

    /**
     * @var knowledgeApplicationSpec
     */
    public $knowledgeApplicationSpec;

    /**
     * @var memApplicationSpec
     */
    public $memApplicationSpec;

    /**
     * @var string
     */
    public $modelApi;

    /**
     * @var string
     */
    public $modelApiKey;

    /**
     * @var string
     */
    public $modelBaseUrl;

    /**
     * @var string
     */
    public $modelFrom;

    /**
     * @var string
     */
    public $modelName;

    /**
     * @var parameters[]
     */
    public $parameters;

    /**
     * @var string
     */
    public $payType;

    /**
     * @var string
     */
    public $period;

    /**
     * @var string
     */
    public $polarFSInstanceId;

    /**
     * @var string
     */
    public $promotionCode;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $resourceGroupId;

    /**
     * @var string
     */
    public $securityGroupId;

    /**
     * @var string
     */
    public $securityIPArrayName;

    /**
     * @var string
     */
    public $securityIPList;

    /**
     * @var string
     */
    public $securityIPType;

    /**
     * @var bool
     */
    public $shouldUseModelSpace;

    /**
     * @var string
     */
    public $skillTemplateId;

    /**
     * @var storages[]
     */
    public $storages;

    /**
     * @var tag[]
     */
    public $tag;

    /**
     * @var string
     */
    public $targetVersion;

    /**
     * @var string
     */
    public $usedTime;

    /**
     * @var string
     */
    public $vSwitchId;

    /**
     * @var string
     */
    public $vpcId;

    /**
     * @var string
     */
    public $vpcNatGatewayId;

    /**
     * @var string
     */
    public $zoneId;
    protected $_name = [
        'AIDBClusterId' => 'AIDBClusterId',
        'agenticDBBranchSpec' => 'AgenticDBBranchSpec',
        'agenticDBClusterId' => 'AgenticDBClusterId',
        'applicationType' => 'ApplicationType',
        'architecture' => 'Architecture',
        'authProvider' => 'AuthProvider',
        'authProviderConfig' => 'AuthProviderConfig',
        'autoAllocatePublicEip' => 'AutoAllocatePublicEip',
        'autoCreatePolarFs' => 'AutoCreatePolarFs',
        'autoRenew' => 'AutoRenew',
        'autoUseCoupon' => 'AutoUseCoupon',
        'components' => 'Components',
        'DBClusterId' => 'DBClusterId',
        'description' => 'Description',
        'dnatEntries' => 'DnatEntries',
        'dnatIpAddress' => 'DnatIpAddress',
        'dryRun' => 'DryRun',
        'endpoints' => 'Endpoints',
        'knowledgeApplicationSpec' => 'KnowledgeApplicationSpec',
        'memApplicationSpec' => 'MemApplicationSpec',
        'modelApi' => 'ModelApi',
        'modelApiKey' => 'ModelApiKey',
        'modelBaseUrl' => 'ModelBaseUrl',
        'modelFrom' => 'ModelFrom',
        'modelName' => 'ModelName',
        'parameters' => 'Parameters',
        'payType' => 'PayType',
        'period' => 'Period',
        'polarFSInstanceId' => 'PolarFSInstanceId',
        'promotionCode' => 'PromotionCode',
        'regionId' => 'RegionId',
        'resourceGroupId' => 'ResourceGroupId',
        'securityGroupId' => 'SecurityGroupId',
        'securityIPArrayName' => 'SecurityIPArrayName',
        'securityIPList' => 'SecurityIPList',
        'securityIPType' => 'SecurityIPType',
        'shouldUseModelSpace' => 'ShouldUseModelSpace',
        'skillTemplateId' => 'SkillTemplateId',
        'storages' => 'Storages',
        'tag' => 'Tag',
        'targetVersion' => 'TargetVersion',
        'usedTime' => 'UsedTime',
        'vSwitchId' => 'VSwitchId',
        'vpcId' => 'VpcId',
        'vpcNatGatewayId' => 'VpcNatGatewayId',
        'zoneId' => 'ZoneId',
    ];

    public function validate()
    {
        if (null !== $this->agenticDBBranchSpec) {
            $this->agenticDBBranchSpec->validate();
        }
        if (\is_array($this->components)) {
            Model::validateArray($this->components);
        }
        if (\is_array($this->dnatEntries)) {
            Model::validateArray($this->dnatEntries);
        }
        if (\is_array($this->endpoints)) {
            Model::validateArray($this->endpoints);
        }
        if (null !== $this->knowledgeApplicationSpec) {
            $this->knowledgeApplicationSpec->validate();
        }
        if (null !== $this->memApplicationSpec) {
            $this->memApplicationSpec->validate();
        }
        if (\is_array($this->parameters)) {
            Model::validateArray($this->parameters);
        }
        if (\is_array($this->storages)) {
            Model::validateArray($this->storages);
        }
        if (\is_array($this->tag)) {
            Model::validateArray($this->tag);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->AIDBClusterId) {
            $res['AIDBClusterId'] = $this->AIDBClusterId;
        }

        if (null !== $this->agenticDBBranchSpec) {
            $res['AgenticDBBranchSpec'] = null !== $this->agenticDBBranchSpec ? $this->agenticDBBranchSpec->toArray($noStream) : $this->agenticDBBranchSpec;
        }

        if (null !== $this->agenticDBClusterId) {
            $res['AgenticDBClusterId'] = $this->agenticDBClusterId;
        }

        if (null !== $this->applicationType) {
            $res['ApplicationType'] = $this->applicationType;
        }

        if (null !== $this->architecture) {
            $res['Architecture'] = $this->architecture;
        }

        if (null !== $this->authProvider) {
            $res['AuthProvider'] = $this->authProvider;
        }

        if (null !== $this->authProviderConfig) {
            $res['AuthProviderConfig'] = $this->authProviderConfig;
        }

        if (null !== $this->autoAllocatePublicEip) {
            $res['AutoAllocatePublicEip'] = $this->autoAllocatePublicEip;
        }

        if (null !== $this->autoCreatePolarFs) {
            $res['AutoCreatePolarFs'] = $this->autoCreatePolarFs;
        }

        if (null !== $this->autoRenew) {
            $res['AutoRenew'] = $this->autoRenew;
        }

        if (null !== $this->autoUseCoupon) {
            $res['AutoUseCoupon'] = $this->autoUseCoupon;
        }

        if (null !== $this->components) {
            if (\is_array($this->components)) {
                $res['Components'] = [];
                $n1 = 0;
                foreach ($this->components as $item1) {
                    $res['Components'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->DBClusterId) {
            $res['DBClusterId'] = $this->DBClusterId;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->dnatEntries) {
            if (\is_array($this->dnatEntries)) {
                $res['DnatEntries'] = [];
                $n1 = 0;
                foreach ($this->dnatEntries as $item1) {
                    $res['DnatEntries'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->dnatIpAddress) {
            $res['DnatIpAddress'] = $this->dnatIpAddress;
        }

        if (null !== $this->dryRun) {
            $res['DryRun'] = $this->dryRun;
        }

        if (null !== $this->endpoints) {
            if (\is_array($this->endpoints)) {
                $res['Endpoints'] = [];
                $n1 = 0;
                foreach ($this->endpoints as $item1) {
                    $res['Endpoints'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->knowledgeApplicationSpec) {
            $res['KnowledgeApplicationSpec'] = null !== $this->knowledgeApplicationSpec ? $this->knowledgeApplicationSpec->toArray($noStream) : $this->knowledgeApplicationSpec;
        }

        if (null !== $this->memApplicationSpec) {
            $res['MemApplicationSpec'] = null !== $this->memApplicationSpec ? $this->memApplicationSpec->toArray($noStream) : $this->memApplicationSpec;
        }

        if (null !== $this->modelApi) {
            $res['ModelApi'] = $this->modelApi;
        }

        if (null !== $this->modelApiKey) {
            $res['ModelApiKey'] = $this->modelApiKey;
        }

        if (null !== $this->modelBaseUrl) {
            $res['ModelBaseUrl'] = $this->modelBaseUrl;
        }

        if (null !== $this->modelFrom) {
            $res['ModelFrom'] = $this->modelFrom;
        }

        if (null !== $this->modelName) {
            $res['ModelName'] = $this->modelName;
        }

        if (null !== $this->parameters) {
            if (\is_array($this->parameters)) {
                $res['Parameters'] = [];
                $n1 = 0;
                foreach ($this->parameters as $item1) {
                    $res['Parameters'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->payType) {
            $res['PayType'] = $this->payType;
        }

        if (null !== $this->period) {
            $res['Period'] = $this->period;
        }

        if (null !== $this->polarFSInstanceId) {
            $res['PolarFSInstanceId'] = $this->polarFSInstanceId;
        }

        if (null !== $this->promotionCode) {
            $res['PromotionCode'] = $this->promotionCode;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->resourceGroupId) {
            $res['ResourceGroupId'] = $this->resourceGroupId;
        }

        if (null !== $this->securityGroupId) {
            $res['SecurityGroupId'] = $this->securityGroupId;
        }

        if (null !== $this->securityIPArrayName) {
            $res['SecurityIPArrayName'] = $this->securityIPArrayName;
        }

        if (null !== $this->securityIPList) {
            $res['SecurityIPList'] = $this->securityIPList;
        }

        if (null !== $this->securityIPType) {
            $res['SecurityIPType'] = $this->securityIPType;
        }

        if (null !== $this->shouldUseModelSpace) {
            $res['ShouldUseModelSpace'] = $this->shouldUseModelSpace;
        }

        if (null !== $this->skillTemplateId) {
            $res['SkillTemplateId'] = $this->skillTemplateId;
        }

        if (null !== $this->storages) {
            if (\is_array($this->storages)) {
                $res['Storages'] = [];
                $n1 = 0;
                foreach ($this->storages as $item1) {
                    $res['Storages'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->tag) {
            if (\is_array($this->tag)) {
                $res['Tag'] = [];
                $n1 = 0;
                foreach ($this->tag as $item1) {
                    $res['Tag'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->targetVersion) {
            $res['TargetVersion'] = $this->targetVersion;
        }

        if (null !== $this->usedTime) {
            $res['UsedTime'] = $this->usedTime;
        }

        if (null !== $this->vSwitchId) {
            $res['VSwitchId'] = $this->vSwitchId;
        }

        if (null !== $this->vpcId) {
            $res['VpcId'] = $this->vpcId;
        }

        if (null !== $this->vpcNatGatewayId) {
            $res['VpcNatGatewayId'] = $this->vpcNatGatewayId;
        }

        if (null !== $this->zoneId) {
            $res['ZoneId'] = $this->zoneId;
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
        if (isset($map['AIDBClusterId'])) {
            $model->AIDBClusterId = $map['AIDBClusterId'];
        }

        if (isset($map['AgenticDBBranchSpec'])) {
            $model->agenticDBBranchSpec = agenticDBBranchSpec::fromMap($map['AgenticDBBranchSpec']);
        }

        if (isset($map['AgenticDBClusterId'])) {
            $model->agenticDBClusterId = $map['AgenticDBClusterId'];
        }

        if (isset($map['ApplicationType'])) {
            $model->applicationType = $map['ApplicationType'];
        }

        if (isset($map['Architecture'])) {
            $model->architecture = $map['Architecture'];
        }

        if (isset($map['AuthProvider'])) {
            $model->authProvider = $map['AuthProvider'];
        }

        if (isset($map['AuthProviderConfig'])) {
            $model->authProviderConfig = $map['AuthProviderConfig'];
        }

        if (isset($map['AutoAllocatePublicEip'])) {
            $model->autoAllocatePublicEip = $map['AutoAllocatePublicEip'];
        }

        if (isset($map['AutoCreatePolarFs'])) {
            $model->autoCreatePolarFs = $map['AutoCreatePolarFs'];
        }

        if (isset($map['AutoRenew'])) {
            $model->autoRenew = $map['AutoRenew'];
        }

        if (isset($map['AutoUseCoupon'])) {
            $model->autoUseCoupon = $map['AutoUseCoupon'];
        }

        if (isset($map['Components'])) {
            if (!empty($map['Components'])) {
                $model->components = [];
                $n1 = 0;
                foreach ($map['Components'] as $item1) {
                    $model->components[$n1] = components::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['DBClusterId'])) {
            $model->DBClusterId = $map['DBClusterId'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['DnatEntries'])) {
            if (!empty($map['DnatEntries'])) {
                $model->dnatEntries = [];
                $n1 = 0;
                foreach ($map['DnatEntries'] as $item1) {
                    $model->dnatEntries[$n1] = dnatEntries::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['DnatIpAddress'])) {
            $model->dnatIpAddress = $map['DnatIpAddress'];
        }

        if (isset($map['DryRun'])) {
            $model->dryRun = $map['DryRun'];
        }

        if (isset($map['Endpoints'])) {
            if (!empty($map['Endpoints'])) {
                $model->endpoints = [];
                $n1 = 0;
                foreach ($map['Endpoints'] as $item1) {
                    $model->endpoints[$n1] = endpoints::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['KnowledgeApplicationSpec'])) {
            $model->knowledgeApplicationSpec = knowledgeApplicationSpec::fromMap($map['KnowledgeApplicationSpec']);
        }

        if (isset($map['MemApplicationSpec'])) {
            $model->memApplicationSpec = memApplicationSpec::fromMap($map['MemApplicationSpec']);
        }

        if (isset($map['ModelApi'])) {
            $model->modelApi = $map['ModelApi'];
        }

        if (isset($map['ModelApiKey'])) {
            $model->modelApiKey = $map['ModelApiKey'];
        }

        if (isset($map['ModelBaseUrl'])) {
            $model->modelBaseUrl = $map['ModelBaseUrl'];
        }

        if (isset($map['ModelFrom'])) {
            $model->modelFrom = $map['ModelFrom'];
        }

        if (isset($map['ModelName'])) {
            $model->modelName = $map['ModelName'];
        }

        if (isset($map['Parameters'])) {
            if (!empty($map['Parameters'])) {
                $model->parameters = [];
                $n1 = 0;
                foreach ($map['Parameters'] as $item1) {
                    $model->parameters[$n1] = parameters::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['PayType'])) {
            $model->payType = $map['PayType'];
        }

        if (isset($map['Period'])) {
            $model->period = $map['Period'];
        }

        if (isset($map['PolarFSInstanceId'])) {
            $model->polarFSInstanceId = $map['PolarFSInstanceId'];
        }

        if (isset($map['PromotionCode'])) {
            $model->promotionCode = $map['PromotionCode'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['ResourceGroupId'])) {
            $model->resourceGroupId = $map['ResourceGroupId'];
        }

        if (isset($map['SecurityGroupId'])) {
            $model->securityGroupId = $map['SecurityGroupId'];
        }

        if (isset($map['SecurityIPArrayName'])) {
            $model->securityIPArrayName = $map['SecurityIPArrayName'];
        }

        if (isset($map['SecurityIPList'])) {
            $model->securityIPList = $map['SecurityIPList'];
        }

        if (isset($map['SecurityIPType'])) {
            $model->securityIPType = $map['SecurityIPType'];
        }

        if (isset($map['ShouldUseModelSpace'])) {
            $model->shouldUseModelSpace = $map['ShouldUseModelSpace'];
        }

        if (isset($map['SkillTemplateId'])) {
            $model->skillTemplateId = $map['SkillTemplateId'];
        }

        if (isset($map['Storages'])) {
            if (!empty($map['Storages'])) {
                $model->storages = [];
                $n1 = 0;
                foreach ($map['Storages'] as $item1) {
                    $model->storages[$n1] = storages::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Tag'])) {
            if (!empty($map['Tag'])) {
                $model->tag = [];
                $n1 = 0;
                foreach ($map['Tag'] as $item1) {
                    $model->tag[$n1] = tag::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['TargetVersion'])) {
            $model->targetVersion = $map['TargetVersion'];
        }

        if (isset($map['UsedTime'])) {
            $model->usedTime = $map['UsedTime'];
        }

        if (isset($map['VSwitchId'])) {
            $model->vSwitchId = $map['VSwitchId'];
        }

        if (isset($map['VpcId'])) {
            $model->vpcId = $map['VpcId'];
        }

        if (isset($map['VpcNatGatewayId'])) {
            $model->vpcNatGatewayId = $map['VpcNatGatewayId'];
        }

        if (isset($map['ZoneId'])) {
            $model->zoneId = $map['ZoneId'];
        }

        return $model;
    }
}
