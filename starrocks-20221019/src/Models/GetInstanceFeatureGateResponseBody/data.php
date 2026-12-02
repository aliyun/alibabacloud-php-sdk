<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Starrocks\V20221019\Models\GetInstanceFeatureGateResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Starrocks\V20221019\Models\GetInstanceFeatureGateResponseBody\data\managedKvVolumeSets;

class data extends Model
{
    /**
     * @var bool
     */
    public $consoleControlRestart;

    /**
     * @var bool
     */
    public $enableManageMv;

    /**
     * @var bool
     */
    public $fullManagedSecurityGroup;

    /**
     * @var bool
     */
    public $mountDlfMetaToken;

    /**
     * @var string[]
     */
    public $supportAddConfigTypes;

    /**
     * @var bool
     */
    public $supportBackup;

    /**
     * @var bool
     */
    public $supportConvertComputeFreeToPostPaid;

    /**
     * @var bool
     */
    public $supportCreateAgent;

    /**
     * @var bool
     */
    public $supportCreateNonStandardNodeGroup;

    /**
     * @var bool
     */
    public $supportEed;

    /**
     * @var bool
     */
    public $supportEnableAi;

    /**
     * @var bool
     */
    public $supportEnableSSL;

    /**
     * @var bool
     */
    public $supportFastModeModifyConfig;

    /**
     * @var bool
     */
    public $supportFastModeModifyResource;

    /**
     * @var bool
     */
    public $supportFastRestart;

    /**
     * @var bool
     */
    public $supportFeGateway;

    /**
     * @var bool
     */
    public $supportHostAlias;

    /**
     * @var bool
     */
    public $supportModifyTimezone;

    /**
     * @var bool
     */
    public $supportMultiAZ;

    /**
     * @var bool
     */
    public $useComputeNode;

    /**
     * @var string
     */
    public $kvComputeGroupUnavailableReason;

    /**
     * @var managedKvVolumeSets[]
     */
    public $managedKvVolumeSets;

    /**
     * @var string
     */
    public $multimodalComputeGroupUnavailableReason;

    /**
     * @var bool
     */
    public $supportCompactionService;

    /**
     * @var bool
     */
    public $supportCompactionServiceWhiteList;

    /**
     * @var bool
     */
    public $supportKvComputeGroup;

    /**
     * @var bool
     */
    public $supportLoadBasedAutoScaling;

    /**
     * @var bool
     */
    public $supportMultimodalComputeGroup;

    /**
     * @var bool
     */
    public $supportSplitKvDisks;

    /**
     * @var string[]
     */
    public $supportedWarehouseTypes;
    protected $_name = [
        'consoleControlRestart' => 'ConsoleControlRestart',
        'enableManageMv' => 'EnableManageMv',
        'fullManagedSecurityGroup' => 'FullManagedSecurityGroup',
        'mountDlfMetaToken' => 'MountDlfMetaToken',
        'supportAddConfigTypes' => 'SupportAddConfigTypes',
        'supportBackup' => 'SupportBackup',
        'supportConvertComputeFreeToPostPaid' => 'SupportConvertComputeFreeToPostPaid',
        'supportCreateAgent' => 'SupportCreateAgent',
        'supportCreateNonStandardNodeGroup' => 'SupportCreateNonStandardNodeGroup',
        'supportEed' => 'SupportEed',
        'supportEnableAi' => 'SupportEnableAi',
        'supportEnableSSL' => 'SupportEnableSSL',
        'supportFastModeModifyConfig' => 'SupportFastModeModifyConfig',
        'supportFastModeModifyResource' => 'SupportFastModeModifyResource',
        'supportFastRestart' => 'SupportFastRestart',
        'supportFeGateway' => 'SupportFeGateway',
        'supportHostAlias' => 'SupportHostAlias',
        'supportModifyTimezone' => 'SupportModifyTimezone',
        'supportMultiAZ' => 'SupportMultiAZ',
        'useComputeNode' => 'UseComputeNode',
        'kvComputeGroupUnavailableReason' => 'kvComputeGroupUnavailableReason',
        'managedKvVolumeSets' => 'managedKvVolumeSets',
        'multimodalComputeGroupUnavailableReason' => 'multimodalComputeGroupUnavailableReason',
        'supportCompactionService' => 'supportCompactionService',
        'supportCompactionServiceWhiteList' => 'supportCompactionServiceWhiteList',
        'supportKvComputeGroup' => 'supportKvComputeGroup',
        'supportLoadBasedAutoScaling' => 'supportLoadBasedAutoScaling',
        'supportMultimodalComputeGroup' => 'supportMultimodalComputeGroup',
        'supportSplitKvDisks' => 'supportSplitKvDisks',
        'supportedWarehouseTypes' => 'supportedWarehouseTypes',
    ];

    public function validate()
    {
        if (\is_array($this->supportAddConfigTypes)) {
            Model::validateArray($this->supportAddConfigTypes);
        }
        if (\is_array($this->managedKvVolumeSets)) {
            Model::validateArray($this->managedKvVolumeSets);
        }
        if (\is_array($this->supportedWarehouseTypes)) {
            Model::validateArray($this->supportedWarehouseTypes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->consoleControlRestart) {
            $res['ConsoleControlRestart'] = $this->consoleControlRestart;
        }

        if (null !== $this->enableManageMv) {
            $res['EnableManageMv'] = $this->enableManageMv;
        }

        if (null !== $this->fullManagedSecurityGroup) {
            $res['FullManagedSecurityGroup'] = $this->fullManagedSecurityGroup;
        }

        if (null !== $this->mountDlfMetaToken) {
            $res['MountDlfMetaToken'] = $this->mountDlfMetaToken;
        }

        if (null !== $this->supportAddConfigTypes) {
            if (\is_array($this->supportAddConfigTypes)) {
                $res['SupportAddConfigTypes'] = [];
                $n1 = 0;
                foreach ($this->supportAddConfigTypes as $item1) {
                    $res['SupportAddConfigTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->supportBackup) {
            $res['SupportBackup'] = $this->supportBackup;
        }

        if (null !== $this->supportConvertComputeFreeToPostPaid) {
            $res['SupportConvertComputeFreeToPostPaid'] = $this->supportConvertComputeFreeToPostPaid;
        }

        if (null !== $this->supportCreateAgent) {
            $res['SupportCreateAgent'] = $this->supportCreateAgent;
        }

        if (null !== $this->supportCreateNonStandardNodeGroup) {
            $res['SupportCreateNonStandardNodeGroup'] = $this->supportCreateNonStandardNodeGroup;
        }

        if (null !== $this->supportEed) {
            $res['SupportEed'] = $this->supportEed;
        }

        if (null !== $this->supportEnableAi) {
            $res['SupportEnableAi'] = $this->supportEnableAi;
        }

        if (null !== $this->supportEnableSSL) {
            $res['SupportEnableSSL'] = $this->supportEnableSSL;
        }

        if (null !== $this->supportFastModeModifyConfig) {
            $res['SupportFastModeModifyConfig'] = $this->supportFastModeModifyConfig;
        }

        if (null !== $this->supportFastModeModifyResource) {
            $res['SupportFastModeModifyResource'] = $this->supportFastModeModifyResource;
        }

        if (null !== $this->supportFastRestart) {
            $res['SupportFastRestart'] = $this->supportFastRestart;
        }

        if (null !== $this->supportFeGateway) {
            $res['SupportFeGateway'] = $this->supportFeGateway;
        }

        if (null !== $this->supportHostAlias) {
            $res['SupportHostAlias'] = $this->supportHostAlias;
        }

        if (null !== $this->supportModifyTimezone) {
            $res['SupportModifyTimezone'] = $this->supportModifyTimezone;
        }

        if (null !== $this->supportMultiAZ) {
            $res['SupportMultiAZ'] = $this->supportMultiAZ;
        }

        if (null !== $this->useComputeNode) {
            $res['UseComputeNode'] = $this->useComputeNode;
        }

        if (null !== $this->kvComputeGroupUnavailableReason) {
            $res['kvComputeGroupUnavailableReason'] = $this->kvComputeGroupUnavailableReason;
        }

        if (null !== $this->managedKvVolumeSets) {
            if (\is_array($this->managedKvVolumeSets)) {
                $res['managedKvVolumeSets'] = [];
                $n1 = 0;
                foreach ($this->managedKvVolumeSets as $item1) {
                    $res['managedKvVolumeSets'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->multimodalComputeGroupUnavailableReason) {
            $res['multimodalComputeGroupUnavailableReason'] = $this->multimodalComputeGroupUnavailableReason;
        }

        if (null !== $this->supportCompactionService) {
            $res['supportCompactionService'] = $this->supportCompactionService;
        }

        if (null !== $this->supportCompactionServiceWhiteList) {
            $res['supportCompactionServiceWhiteList'] = $this->supportCompactionServiceWhiteList;
        }

        if (null !== $this->supportKvComputeGroup) {
            $res['supportKvComputeGroup'] = $this->supportKvComputeGroup;
        }

        if (null !== $this->supportLoadBasedAutoScaling) {
            $res['supportLoadBasedAutoScaling'] = $this->supportLoadBasedAutoScaling;
        }

        if (null !== $this->supportMultimodalComputeGroup) {
            $res['supportMultimodalComputeGroup'] = $this->supportMultimodalComputeGroup;
        }

        if (null !== $this->supportSplitKvDisks) {
            $res['supportSplitKvDisks'] = $this->supportSplitKvDisks;
        }

        if (null !== $this->supportedWarehouseTypes) {
            if (\is_array($this->supportedWarehouseTypes)) {
                $res['supportedWarehouseTypes'] = [];
                $n1 = 0;
                foreach ($this->supportedWarehouseTypes as $item1) {
                    $res['supportedWarehouseTypes'][$n1] = $item1;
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
        if (isset($map['ConsoleControlRestart'])) {
            $model->consoleControlRestart = $map['ConsoleControlRestart'];
        }

        if (isset($map['EnableManageMv'])) {
            $model->enableManageMv = $map['EnableManageMv'];
        }

        if (isset($map['FullManagedSecurityGroup'])) {
            $model->fullManagedSecurityGroup = $map['FullManagedSecurityGroup'];
        }

        if (isset($map['MountDlfMetaToken'])) {
            $model->mountDlfMetaToken = $map['MountDlfMetaToken'];
        }

        if (isset($map['SupportAddConfigTypes'])) {
            if (!empty($map['SupportAddConfigTypes'])) {
                $model->supportAddConfigTypes = [];
                $n1 = 0;
                foreach ($map['SupportAddConfigTypes'] as $item1) {
                    $model->supportAddConfigTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SupportBackup'])) {
            $model->supportBackup = $map['SupportBackup'];
        }

        if (isset($map['SupportConvertComputeFreeToPostPaid'])) {
            $model->supportConvertComputeFreeToPostPaid = $map['SupportConvertComputeFreeToPostPaid'];
        }

        if (isset($map['SupportCreateAgent'])) {
            $model->supportCreateAgent = $map['SupportCreateAgent'];
        }

        if (isset($map['SupportCreateNonStandardNodeGroup'])) {
            $model->supportCreateNonStandardNodeGroup = $map['SupportCreateNonStandardNodeGroup'];
        }

        if (isset($map['SupportEed'])) {
            $model->supportEed = $map['SupportEed'];
        }

        if (isset($map['SupportEnableAi'])) {
            $model->supportEnableAi = $map['SupportEnableAi'];
        }

        if (isset($map['SupportEnableSSL'])) {
            $model->supportEnableSSL = $map['SupportEnableSSL'];
        }

        if (isset($map['SupportFastModeModifyConfig'])) {
            $model->supportFastModeModifyConfig = $map['SupportFastModeModifyConfig'];
        }

        if (isset($map['SupportFastModeModifyResource'])) {
            $model->supportFastModeModifyResource = $map['SupportFastModeModifyResource'];
        }

        if (isset($map['SupportFastRestart'])) {
            $model->supportFastRestart = $map['SupportFastRestart'];
        }

        if (isset($map['SupportFeGateway'])) {
            $model->supportFeGateway = $map['SupportFeGateway'];
        }

        if (isset($map['SupportHostAlias'])) {
            $model->supportHostAlias = $map['SupportHostAlias'];
        }

        if (isset($map['SupportModifyTimezone'])) {
            $model->supportModifyTimezone = $map['SupportModifyTimezone'];
        }

        if (isset($map['SupportMultiAZ'])) {
            $model->supportMultiAZ = $map['SupportMultiAZ'];
        }

        if (isset($map['UseComputeNode'])) {
            $model->useComputeNode = $map['UseComputeNode'];
        }

        if (isset($map['kvComputeGroupUnavailableReason'])) {
            $model->kvComputeGroupUnavailableReason = $map['kvComputeGroupUnavailableReason'];
        }

        if (isset($map['managedKvVolumeSets'])) {
            if (!empty($map['managedKvVolumeSets'])) {
                $model->managedKvVolumeSets = [];
                $n1 = 0;
                foreach ($map['managedKvVolumeSets'] as $item1) {
                    $model->managedKvVolumeSets[$n1] = managedKvVolumeSets::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['multimodalComputeGroupUnavailableReason'])) {
            $model->multimodalComputeGroupUnavailableReason = $map['multimodalComputeGroupUnavailableReason'];
        }

        if (isset($map['supportCompactionService'])) {
            $model->supportCompactionService = $map['supportCompactionService'];
        }

        if (isset($map['supportCompactionServiceWhiteList'])) {
            $model->supportCompactionServiceWhiteList = $map['supportCompactionServiceWhiteList'];
        }

        if (isset($map['supportKvComputeGroup'])) {
            $model->supportKvComputeGroup = $map['supportKvComputeGroup'];
        }

        if (isset($map['supportLoadBasedAutoScaling'])) {
            $model->supportLoadBasedAutoScaling = $map['supportLoadBasedAutoScaling'];
        }

        if (isset($map['supportMultimodalComputeGroup'])) {
            $model->supportMultimodalComputeGroup = $map['supportMultimodalComputeGroup'];
        }

        if (isset($map['supportSplitKvDisks'])) {
            $model->supportSplitKvDisks = $map['supportSplitKvDisks'];
        }

        if (isset($map['supportedWarehouseTypes'])) {
            if (!empty($map['supportedWarehouseTypes'])) {
                $model->supportedWarehouseTypes = [];
                $n1 = 0;
                foreach ($map['supportedWarehouseTypes'] as $item1) {
                    $model->supportedWarehouseTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
