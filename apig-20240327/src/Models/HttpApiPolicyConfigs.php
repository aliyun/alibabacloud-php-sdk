<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\HttpApiPolicyConfigs\semanticRouterConfig;

class HttpApiPolicyConfigs extends Model
{
    /**
     * @var AiBasicGuardrailConfig
     */
    public $aiBasicGuardrailConfig;

    /**
     * @var AiCacheConfig
     */
    public $aiCacheConfig;

    /**
     * @var AiFallbackConfig
     */
    public $aiFallbackConfig;

    /**
     * @var AiNetworkSearchConfig
     */
    public $aiNetworkSearchConfig;

    /**
     * @var AiSecurityGuardConfig
     */
    public $aiSecurityGuardConfig;

    /**
     * @var AiStatisticsConfig
     */
    public $aiStatisticsConfig;

    /**
     * @var AiTokenRateLimitConfig
     */
    public $aiTokenRateLimitConfig;

    /**
     * @var AiToolSelectionConfig
     */
    public $aiToolSelectionConfig;

    /**
     * @var bool
     */
    public $enable;

    /**
     * @var HttpApiPolicyReference
     */
    public $policyReference;

    /**
     * @var semanticRouterConfig
     */
    public $semanticRouterConfig;

    /**
     * @var HttpRouteSystemParameters
     */
    public $systemParametersConfig;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'aiBasicGuardrailConfig' => 'aiBasicGuardrailConfig',
        'aiCacheConfig' => 'aiCacheConfig',
        'aiFallbackConfig' => 'aiFallbackConfig',
        'aiNetworkSearchConfig' => 'aiNetworkSearchConfig',
        'aiSecurityGuardConfig' => 'aiSecurityGuardConfig',
        'aiStatisticsConfig' => 'aiStatisticsConfig',
        'aiTokenRateLimitConfig' => 'aiTokenRateLimitConfig',
        'aiToolSelectionConfig' => 'aiToolSelectionConfig',
        'enable' => 'enable',
        'policyReference' => 'policyReference',
        'semanticRouterConfig' => 'semanticRouterConfig',
        'systemParametersConfig' => 'systemParametersConfig',
        'type' => 'type',
    ];

    public function validate()
    {
        if (null !== $this->aiBasicGuardrailConfig) {
            $this->aiBasicGuardrailConfig->validate();
        }
        if (null !== $this->aiCacheConfig) {
            $this->aiCacheConfig->validate();
        }
        if (null !== $this->aiFallbackConfig) {
            $this->aiFallbackConfig->validate();
        }
        if (null !== $this->aiNetworkSearchConfig) {
            $this->aiNetworkSearchConfig->validate();
        }
        if (null !== $this->aiSecurityGuardConfig) {
            $this->aiSecurityGuardConfig->validate();
        }
        if (null !== $this->aiStatisticsConfig) {
            $this->aiStatisticsConfig->validate();
        }
        if (null !== $this->aiTokenRateLimitConfig) {
            $this->aiTokenRateLimitConfig->validate();
        }
        if (null !== $this->aiToolSelectionConfig) {
            $this->aiToolSelectionConfig->validate();
        }
        if (null !== $this->policyReference) {
            $this->policyReference->validate();
        }
        if (null !== $this->semanticRouterConfig) {
            $this->semanticRouterConfig->validate();
        }
        if (null !== $this->systemParametersConfig) {
            $this->systemParametersConfig->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aiBasicGuardrailConfig) {
            $res['aiBasicGuardrailConfig'] = null !== $this->aiBasicGuardrailConfig ? $this->aiBasicGuardrailConfig->toArray($noStream) : $this->aiBasicGuardrailConfig;
        }

        if (null !== $this->aiCacheConfig) {
            $res['aiCacheConfig'] = null !== $this->aiCacheConfig ? $this->aiCacheConfig->toArray($noStream) : $this->aiCacheConfig;
        }

        if (null !== $this->aiFallbackConfig) {
            $res['aiFallbackConfig'] = null !== $this->aiFallbackConfig ? $this->aiFallbackConfig->toArray($noStream) : $this->aiFallbackConfig;
        }

        if (null !== $this->aiNetworkSearchConfig) {
            $res['aiNetworkSearchConfig'] = null !== $this->aiNetworkSearchConfig ? $this->aiNetworkSearchConfig->toArray($noStream) : $this->aiNetworkSearchConfig;
        }

        if (null !== $this->aiSecurityGuardConfig) {
            $res['aiSecurityGuardConfig'] = null !== $this->aiSecurityGuardConfig ? $this->aiSecurityGuardConfig->toArray($noStream) : $this->aiSecurityGuardConfig;
        }

        if (null !== $this->aiStatisticsConfig) {
            $res['aiStatisticsConfig'] = null !== $this->aiStatisticsConfig ? $this->aiStatisticsConfig->toArray($noStream) : $this->aiStatisticsConfig;
        }

        if (null !== $this->aiTokenRateLimitConfig) {
            $res['aiTokenRateLimitConfig'] = null !== $this->aiTokenRateLimitConfig ? $this->aiTokenRateLimitConfig->toArray($noStream) : $this->aiTokenRateLimitConfig;
        }

        if (null !== $this->aiToolSelectionConfig) {
            $res['aiToolSelectionConfig'] = null !== $this->aiToolSelectionConfig ? $this->aiToolSelectionConfig->toArray($noStream) : $this->aiToolSelectionConfig;
        }

        if (null !== $this->enable) {
            $res['enable'] = $this->enable;
        }

        if (null !== $this->policyReference) {
            $res['policyReference'] = null !== $this->policyReference ? $this->policyReference->toArray($noStream) : $this->policyReference;
        }

        if (null !== $this->semanticRouterConfig) {
            $res['semanticRouterConfig'] = null !== $this->semanticRouterConfig ? $this->semanticRouterConfig->toArray($noStream) : $this->semanticRouterConfig;
        }

        if (null !== $this->systemParametersConfig) {
            $res['systemParametersConfig'] = null !== $this->systemParametersConfig ? $this->systemParametersConfig->toArray($noStream) : $this->systemParametersConfig;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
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
        if (isset($map['aiBasicGuardrailConfig'])) {
            $model->aiBasicGuardrailConfig = AiBasicGuardrailConfig::fromMap($map['aiBasicGuardrailConfig']);
        }

        if (isset($map['aiCacheConfig'])) {
            $model->aiCacheConfig = AiCacheConfig::fromMap($map['aiCacheConfig']);
        }

        if (isset($map['aiFallbackConfig'])) {
            $model->aiFallbackConfig = AiFallbackConfig::fromMap($map['aiFallbackConfig']);
        }

        if (isset($map['aiNetworkSearchConfig'])) {
            $model->aiNetworkSearchConfig = AiNetworkSearchConfig::fromMap($map['aiNetworkSearchConfig']);
        }

        if (isset($map['aiSecurityGuardConfig'])) {
            $model->aiSecurityGuardConfig = AiSecurityGuardConfig::fromMap($map['aiSecurityGuardConfig']);
        }

        if (isset($map['aiStatisticsConfig'])) {
            $model->aiStatisticsConfig = AiStatisticsConfig::fromMap($map['aiStatisticsConfig']);
        }

        if (isset($map['aiTokenRateLimitConfig'])) {
            $model->aiTokenRateLimitConfig = AiTokenRateLimitConfig::fromMap($map['aiTokenRateLimitConfig']);
        }

        if (isset($map['aiToolSelectionConfig'])) {
            $model->aiToolSelectionConfig = AiToolSelectionConfig::fromMap($map['aiToolSelectionConfig']);
        }

        if (isset($map['enable'])) {
            $model->enable = $map['enable'];
        }

        if (isset($map['policyReference'])) {
            $model->policyReference = HttpApiPolicyReference::fromMap($map['policyReference']);
        }

        if (isset($map['semanticRouterConfig'])) {
            $model->semanticRouterConfig = semanticRouterConfig::fromMap($map['semanticRouterConfig']);
        }

        if (isset($map['systemParametersConfig'])) {
            $model->systemParametersConfig = HttpRouteSystemParameters::fromMap($map['systemParametersConfig']);
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        return $model;
    }
}
