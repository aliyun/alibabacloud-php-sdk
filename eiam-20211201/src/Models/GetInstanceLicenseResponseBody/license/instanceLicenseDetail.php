<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Eiam\V20211201\Models\GetInstanceLicenseResponseBody\license;

use AlibabaCloud\Dara\Model;

class instanceLicenseDetail extends Model
{
    /**
     * @var string
     */
    public $conditionalAccessPolicyLicenseStatus;

    /**
     * @var string
     */
    public $identityGatewayLicenseStatus;

    /**
     * @var string
     */
    public $m2mApplicationLicenseStatus;

    /**
     * @var int
     */
    public $m2mApplicationQuota;

    /**
     * @var string
     */
    public $mimApplicationLicenseStatus;

    /**
     * @var int
     */
    public $networkAccessEndpointQuota;

    /**
     * @var int
     */
    public $pamActiveUserBaseQuota;

    /**
     * @var int
     */
    public $pamActiveUserPurchasedQuota;

    /**
     * @var bool
     */
    public $pamElasticBillingEnabled;

    /**
     * @var string
     */
    public $pamLicenseStatus;

    /**
     * @var int
     */
    public $prepaidActiveUserNumber;

    /**
     * @var int
     */
    public $userQuota;
    protected $_name = [
        'conditionalAccessPolicyLicenseStatus' => 'ConditionalAccessPolicyLicenseStatus',
        'identityGatewayLicenseStatus' => 'IdentityGatewayLicenseStatus',
        'm2mApplicationLicenseStatus' => 'M2mApplicationLicenseStatus',
        'm2mApplicationQuota' => 'M2mApplicationQuota',
        'mimApplicationLicenseStatus' => 'MimApplicationLicenseStatus',
        'networkAccessEndpointQuota' => 'NetworkAccessEndpointQuota',
        'pamActiveUserBaseQuota' => 'PamActiveUserBaseQuota',
        'pamActiveUserPurchasedQuota' => 'PamActiveUserPurchasedQuota',
        'pamElasticBillingEnabled' => 'PamElasticBillingEnabled',
        'pamLicenseStatus' => 'PamLicenseStatus',
        'prepaidActiveUserNumber' => 'PrepaidActiveUserNumber',
        'userQuota' => 'UserQuota',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->conditionalAccessPolicyLicenseStatus) {
            $res['ConditionalAccessPolicyLicenseStatus'] = $this->conditionalAccessPolicyLicenseStatus;
        }

        if (null !== $this->identityGatewayLicenseStatus) {
            $res['IdentityGatewayLicenseStatus'] = $this->identityGatewayLicenseStatus;
        }

        if (null !== $this->m2mApplicationLicenseStatus) {
            $res['M2mApplicationLicenseStatus'] = $this->m2mApplicationLicenseStatus;
        }

        if (null !== $this->m2mApplicationQuota) {
            $res['M2mApplicationQuota'] = $this->m2mApplicationQuota;
        }

        if (null !== $this->mimApplicationLicenseStatus) {
            $res['MimApplicationLicenseStatus'] = $this->mimApplicationLicenseStatus;
        }

        if (null !== $this->networkAccessEndpointQuota) {
            $res['NetworkAccessEndpointQuota'] = $this->networkAccessEndpointQuota;
        }

        if (null !== $this->pamActiveUserBaseQuota) {
            $res['PamActiveUserBaseQuota'] = $this->pamActiveUserBaseQuota;
        }

        if (null !== $this->pamActiveUserPurchasedQuota) {
            $res['PamActiveUserPurchasedQuota'] = $this->pamActiveUserPurchasedQuota;
        }

        if (null !== $this->pamElasticBillingEnabled) {
            $res['PamElasticBillingEnabled'] = $this->pamElasticBillingEnabled;
        }

        if (null !== $this->pamLicenseStatus) {
            $res['PamLicenseStatus'] = $this->pamLicenseStatus;
        }

        if (null !== $this->prepaidActiveUserNumber) {
            $res['PrepaidActiveUserNumber'] = $this->prepaidActiveUserNumber;
        }

        if (null !== $this->userQuota) {
            $res['UserQuota'] = $this->userQuota;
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
        if (isset($map['ConditionalAccessPolicyLicenseStatus'])) {
            $model->conditionalAccessPolicyLicenseStatus = $map['ConditionalAccessPolicyLicenseStatus'];
        }

        if (isset($map['IdentityGatewayLicenseStatus'])) {
            $model->identityGatewayLicenseStatus = $map['IdentityGatewayLicenseStatus'];
        }

        if (isset($map['M2mApplicationLicenseStatus'])) {
            $model->m2mApplicationLicenseStatus = $map['M2mApplicationLicenseStatus'];
        }

        if (isset($map['M2mApplicationQuota'])) {
            $model->m2mApplicationQuota = $map['M2mApplicationQuota'];
        }

        if (isset($map['MimApplicationLicenseStatus'])) {
            $model->mimApplicationLicenseStatus = $map['MimApplicationLicenseStatus'];
        }

        if (isset($map['NetworkAccessEndpointQuota'])) {
            $model->networkAccessEndpointQuota = $map['NetworkAccessEndpointQuota'];
        }

        if (isset($map['PamActiveUserBaseQuota'])) {
            $model->pamActiveUserBaseQuota = $map['PamActiveUserBaseQuota'];
        }

        if (isset($map['PamActiveUserPurchasedQuota'])) {
            $model->pamActiveUserPurchasedQuota = $map['PamActiveUserPurchasedQuota'];
        }

        if (isset($map['PamElasticBillingEnabled'])) {
            $model->pamElasticBillingEnabled = $map['PamElasticBillingEnabled'];
        }

        if (isset($map['PamLicenseStatus'])) {
            $model->pamLicenseStatus = $map['PamLicenseStatus'];
        }

        if (isset($map['PrepaidActiveUserNumber'])) {
            $model->prepaidActiveUserNumber = $map['PrepaidActiveUserNumber'];
        }

        if (isset($map['UserQuota'])) {
            $model->userQuota = $map['UserQuota'];
        }

        return $model;
    }
}
