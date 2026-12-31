<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Mse\V20190531\Models;

use AlibabaCloud\Dara\Model;

class UpdateGatewayElasticPolicyShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $acceptLanguage;

    /**
     * @var bool
     */
    public $elastic;

    /**
     * @var string
     */
    public $elasticType;

    /**
     * @var string
     */
    public $enableScaleTimePolicyListShrink;

    /**
     * @var string
     */
    public $gatewayUniqueId;

    /**
     * @var bool
     */
    public $loadWarningThreshold;

    /**
     * @var int
     */
    public $maxReplica;

    /**
     * @var string
     */
    public $timePolicyListShrink;
    protected $_name = [
        'acceptLanguage' => 'AcceptLanguage',
        'elastic' => 'Elastic',
        'elasticType' => 'ElasticType',
        'enableScaleTimePolicyListShrink' => 'EnableScaleTimePolicyList',
        'gatewayUniqueId' => 'GatewayUniqueId',
        'loadWarningThreshold' => 'LoadWarningThreshold',
        'maxReplica' => 'MaxReplica',
        'timePolicyListShrink' => 'TimePolicyList',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->acceptLanguage) {
            $res['AcceptLanguage'] = $this->acceptLanguage;
        }

        if (null !== $this->elastic) {
            $res['Elastic'] = $this->elastic;
        }

        if (null !== $this->elasticType) {
            $res['ElasticType'] = $this->elasticType;
        }

        if (null !== $this->enableScaleTimePolicyListShrink) {
            $res['EnableScaleTimePolicyList'] = $this->enableScaleTimePolicyListShrink;
        }

        if (null !== $this->gatewayUniqueId) {
            $res['GatewayUniqueId'] = $this->gatewayUniqueId;
        }

        if (null !== $this->loadWarningThreshold) {
            $res['LoadWarningThreshold'] = $this->loadWarningThreshold;
        }

        if (null !== $this->maxReplica) {
            $res['MaxReplica'] = $this->maxReplica;
        }

        if (null !== $this->timePolicyListShrink) {
            $res['TimePolicyList'] = $this->timePolicyListShrink;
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
        if (isset($map['AcceptLanguage'])) {
            $model->acceptLanguage = $map['AcceptLanguage'];
        }

        if (isset($map['Elastic'])) {
            $model->elastic = $map['Elastic'];
        }

        if (isset($map['ElasticType'])) {
            $model->elasticType = $map['ElasticType'];
        }

        if (isset($map['EnableScaleTimePolicyList'])) {
            $model->enableScaleTimePolicyListShrink = $map['EnableScaleTimePolicyList'];
        }

        if (isset($map['GatewayUniqueId'])) {
            $model->gatewayUniqueId = $map['GatewayUniqueId'];
        }

        if (isset($map['LoadWarningThreshold'])) {
            $model->loadWarningThreshold = $map['LoadWarningThreshold'];
        }

        if (isset($map['MaxReplica'])) {
            $model->maxReplica = $map['MaxReplica'];
        }

        if (isset($map['TimePolicyList'])) {
            $model->timePolicyListShrink = $map['TimePolicyList'];
        }

        return $model;
    }
}
