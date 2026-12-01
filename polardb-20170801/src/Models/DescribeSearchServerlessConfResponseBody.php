<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardb\V20170801\Models;

use AlibabaCloud\Dara\Model;

class DescribeSearchServerlessConfResponseBody extends Model
{
    /**
     * @var string
     */
    public $DBClusterId;

    /**
     * @var string
     */
    public $DBSearchClusterId;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $scaleMax;

    /**
     * @var string
     */
    public $scaleMin;

    /**
     * @var int
     */
    public $serverlessRuleCpuEnlargeThreshold;

    /**
     * @var int
     */
    public $serverlessRuleCpuShrinkThreshold;

    /**
     * @var string
     */
    public $serverlessRuleMode;

    /**
     * @var string
     */
    public $switchs;

    /**
     * @var string
     */
    public $traditionalScaleMaxThreshold;
    protected $_name = [
        'DBClusterId' => 'DBClusterId',
        'DBSearchClusterId' => 'DBSearchClusterId',
        'requestId' => 'RequestId',
        'scaleMax' => 'ScaleMax',
        'scaleMin' => 'ScaleMin',
        'serverlessRuleCpuEnlargeThreshold' => 'ServerlessRuleCpuEnlargeThreshold',
        'serverlessRuleCpuShrinkThreshold' => 'ServerlessRuleCpuShrinkThreshold',
        'serverlessRuleMode' => 'ServerlessRuleMode',
        'switchs' => 'Switchs',
        'traditionalScaleMaxThreshold' => 'TraditionalScaleMaxThreshold',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->DBClusterId) {
            $res['DBClusterId'] = $this->DBClusterId;
        }

        if (null !== $this->DBSearchClusterId) {
            $res['DBSearchClusterId'] = $this->DBSearchClusterId;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->scaleMax) {
            $res['ScaleMax'] = $this->scaleMax;
        }

        if (null !== $this->scaleMin) {
            $res['ScaleMin'] = $this->scaleMin;
        }

        if (null !== $this->serverlessRuleCpuEnlargeThreshold) {
            $res['ServerlessRuleCpuEnlargeThreshold'] = $this->serverlessRuleCpuEnlargeThreshold;
        }

        if (null !== $this->serverlessRuleCpuShrinkThreshold) {
            $res['ServerlessRuleCpuShrinkThreshold'] = $this->serverlessRuleCpuShrinkThreshold;
        }

        if (null !== $this->serverlessRuleMode) {
            $res['ServerlessRuleMode'] = $this->serverlessRuleMode;
        }

        if (null !== $this->switchs) {
            $res['Switchs'] = $this->switchs;
        }

        if (null !== $this->traditionalScaleMaxThreshold) {
            $res['TraditionalScaleMaxThreshold'] = $this->traditionalScaleMaxThreshold;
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
        if (isset($map['DBClusterId'])) {
            $model->DBClusterId = $map['DBClusterId'];
        }

        if (isset($map['DBSearchClusterId'])) {
            $model->DBSearchClusterId = $map['DBSearchClusterId'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['ScaleMax'])) {
            $model->scaleMax = $map['ScaleMax'];
        }

        if (isset($map['ScaleMin'])) {
            $model->scaleMin = $map['ScaleMin'];
        }

        if (isset($map['ServerlessRuleCpuEnlargeThreshold'])) {
            $model->serverlessRuleCpuEnlargeThreshold = $map['ServerlessRuleCpuEnlargeThreshold'];
        }

        if (isset($map['ServerlessRuleCpuShrinkThreshold'])) {
            $model->serverlessRuleCpuShrinkThreshold = $map['ServerlessRuleCpuShrinkThreshold'];
        }

        if (isset($map['ServerlessRuleMode'])) {
            $model->serverlessRuleMode = $map['ServerlessRuleMode'];
        }

        if (isset($map['Switchs'])) {
            $model->switchs = $map['Switchs'];
        }

        if (isset($map['TraditionalScaleMaxThreshold'])) {
            $model->traditionalScaleMaxThreshold = $map['TraditionalScaleMaxThreshold'];
        }

        return $model;
    }
}
