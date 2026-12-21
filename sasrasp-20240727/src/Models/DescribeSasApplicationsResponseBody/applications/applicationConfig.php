<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSasApplicationsResponseBody\applications;

use AlibabaCloud\Dara\Model;

class applicationConfig extends Model
{
    /**
     * @var int
     */
    public $checkTimeout;

    /**
     * @var string[]
     */
    public $checkTypes;

    /**
     * @var bool
     */
    public $closeMem;

    /**
     * @var string
     */
    public $closeMemEnable;

    /**
     * @var bool
     */
    public $closeWeak;

    /**
     * @var string
     */
    public $closeWeakEnable;

    /**
     * @var string
     */
    public $customHeader;

    /**
     * @var bool
     */
    public $dubboEnable;

    /**
     * @var int
     */
    public $monitorCpuMax;

    /**
     * @var bool
     */
    public $monitorEnable;

    /**
     * @var int
     */
    public $monitorJvmMemoryAvailableMin;

    /**
     * @var int
     */
    public $monitorJvmMemoryPercentMax;

    /**
     * @var bool
     */
    public $multipartHardening;

    /**
     * @var string
     */
    public $protectionMode;

    /**
     * @var bool
     */
    public $protectionSwitch;

    /**
     * @var string
     */
    public $ruleGroupId;

    /**
     * @var int
     */
    public $URLCheckTimeout;

    /**
     * @var bool
     */
    public $whitelistAISwitch;
    protected $_name = [
        'checkTimeout' => 'CheckTimeout',
        'checkTypes' => 'CheckTypes',
        'closeMem' => 'CloseMem',
        'closeMemEnable' => 'CloseMemEnable',
        'closeWeak' => 'CloseWeak',
        'closeWeakEnable' => 'CloseWeakEnable',
        'customHeader' => 'CustomHeader',
        'dubboEnable' => 'DubboEnable',
        'monitorCpuMax' => 'MonitorCpuMax',
        'monitorEnable' => 'MonitorEnable',
        'monitorJvmMemoryAvailableMin' => 'MonitorJvmMemoryAvailableMin',
        'monitorJvmMemoryPercentMax' => 'MonitorJvmMemoryPercentMax',
        'multipartHardening' => 'MultipartHardening',
        'protectionMode' => 'ProtectionMode',
        'protectionSwitch' => 'ProtectionSwitch',
        'ruleGroupId' => 'RuleGroupId',
        'URLCheckTimeout' => 'URLCheckTimeout',
        'whitelistAISwitch' => 'WhitelistAISwitch',
    ];

    public function validate()
    {
        if (\is_array($this->checkTypes)) {
            Model::validateArray($this->checkTypes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->checkTimeout) {
            $res['CheckTimeout'] = $this->checkTimeout;
        }

        if (null !== $this->checkTypes) {
            if (\is_array($this->checkTypes)) {
                $res['CheckTypes'] = [];
                $n1 = 0;
                foreach ($this->checkTypes as $item1) {
                    $res['CheckTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->closeMem) {
            $res['CloseMem'] = $this->closeMem;
        }

        if (null !== $this->closeMemEnable) {
            $res['CloseMemEnable'] = $this->closeMemEnable;
        }

        if (null !== $this->closeWeak) {
            $res['CloseWeak'] = $this->closeWeak;
        }

        if (null !== $this->closeWeakEnable) {
            $res['CloseWeakEnable'] = $this->closeWeakEnable;
        }

        if (null !== $this->customHeader) {
            $res['CustomHeader'] = $this->customHeader;
        }

        if (null !== $this->dubboEnable) {
            $res['DubboEnable'] = $this->dubboEnable;
        }

        if (null !== $this->monitorCpuMax) {
            $res['MonitorCpuMax'] = $this->monitorCpuMax;
        }

        if (null !== $this->monitorEnable) {
            $res['MonitorEnable'] = $this->monitorEnable;
        }

        if (null !== $this->monitorJvmMemoryAvailableMin) {
            $res['MonitorJvmMemoryAvailableMin'] = $this->monitorJvmMemoryAvailableMin;
        }

        if (null !== $this->monitorJvmMemoryPercentMax) {
            $res['MonitorJvmMemoryPercentMax'] = $this->monitorJvmMemoryPercentMax;
        }

        if (null !== $this->multipartHardening) {
            $res['MultipartHardening'] = $this->multipartHardening;
        }

        if (null !== $this->protectionMode) {
            $res['ProtectionMode'] = $this->protectionMode;
        }

        if (null !== $this->protectionSwitch) {
            $res['ProtectionSwitch'] = $this->protectionSwitch;
        }

        if (null !== $this->ruleGroupId) {
            $res['RuleGroupId'] = $this->ruleGroupId;
        }

        if (null !== $this->URLCheckTimeout) {
            $res['URLCheckTimeout'] = $this->URLCheckTimeout;
        }

        if (null !== $this->whitelistAISwitch) {
            $res['WhitelistAISwitch'] = $this->whitelistAISwitch;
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
        if (isset($map['CheckTimeout'])) {
            $model->checkTimeout = $map['CheckTimeout'];
        }

        if (isset($map['CheckTypes'])) {
            if (!empty($map['CheckTypes'])) {
                $model->checkTypes = [];
                $n1 = 0;
                foreach ($map['CheckTypes'] as $item1) {
                    $model->checkTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['CloseMem'])) {
            $model->closeMem = $map['CloseMem'];
        }

        if (isset($map['CloseMemEnable'])) {
            $model->closeMemEnable = $map['CloseMemEnable'];
        }

        if (isset($map['CloseWeak'])) {
            $model->closeWeak = $map['CloseWeak'];
        }

        if (isset($map['CloseWeakEnable'])) {
            $model->closeWeakEnable = $map['CloseWeakEnable'];
        }

        if (isset($map['CustomHeader'])) {
            $model->customHeader = $map['CustomHeader'];
        }

        if (isset($map['DubboEnable'])) {
            $model->dubboEnable = $map['DubboEnable'];
        }

        if (isset($map['MonitorCpuMax'])) {
            $model->monitorCpuMax = $map['MonitorCpuMax'];
        }

        if (isset($map['MonitorEnable'])) {
            $model->monitorEnable = $map['MonitorEnable'];
        }

        if (isset($map['MonitorJvmMemoryAvailableMin'])) {
            $model->monitorJvmMemoryAvailableMin = $map['MonitorJvmMemoryAvailableMin'];
        }

        if (isset($map['MonitorJvmMemoryPercentMax'])) {
            $model->monitorJvmMemoryPercentMax = $map['MonitorJvmMemoryPercentMax'];
        }

        if (isset($map['MultipartHardening'])) {
            $model->multipartHardening = $map['MultipartHardening'];
        }

        if (isset($map['ProtectionMode'])) {
            $model->protectionMode = $map['ProtectionMode'];
        }

        if (isset($map['ProtectionSwitch'])) {
            $model->protectionSwitch = $map['ProtectionSwitch'];
        }

        if (isset($map['RuleGroupId'])) {
            $model->ruleGroupId = $map['RuleGroupId'];
        }

        if (isset($map['URLCheckTimeout'])) {
            $model->URLCheckTimeout = $map['URLCheckTimeout'];
        }

        if (isset($map['WhitelistAISwitch'])) {
            $model->whitelistAISwitch = $map['WhitelistAISwitch'];
        }

        return $model;
    }
}
