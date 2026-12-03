<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Edsaic\V20230930\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Edsaic\V20230930\Models\CreateMobileAgentPackageRequest\displayConfig;
use AlibabaCloud\SDK\Edsaic\V20230930\Models\CreateMobileAgentPackageRequest\tag;

class CreateMobileAgentPackageRequest extends Model
{
    /**
     * @var string
     */
    public $amount;

    /**
     * @var bool
     */
    public $autoPay;

    /**
     * @var bool
     */
    public $autoRenew;

    /**
     * @var string
     */
    public $bandwidthPackageId;

    /**
     * @var string
     */
    public $bizRegionId;

    /**
     * @var string
     */
    public $channelCookie;

    /**
     * @var string
     */
    public $cloudPhoneType;

    /**
     * @var string
     */
    public $creditAmount;

    /**
     * @var string
     */
    public $creditConfig;

    /**
     * @var displayConfig
     */
    public $displayConfig;

    /**
     * @var string
     */
    public $imageId;

    /**
     * @var string
     */
    public $instanceName;

    /**
     * @var string
     */
    public $mobileAgentPackageSpec;

    /**
     * @var int
     */
    public $packageSpecId;

    /**
     * @var string
     */
    public $paidCallbackUrl;

    /**
     * @var int
     */
    public $period;

    /**
     * @var string
     */
    public $periodUnit;

    /**
     * @var string
     */
    public $promotionId;

    /**
     * @var tag[]
     */
    public $tag;

    /**
     * @var string
     */
    public $zoneId;
    protected $_name = [
        'amount' => 'Amount',
        'autoPay' => 'AutoPay',
        'autoRenew' => 'AutoRenew',
        'bandwidthPackageId' => 'BandwidthPackageId',
        'bizRegionId' => 'BizRegionId',
        'channelCookie' => 'ChannelCookie',
        'cloudPhoneType' => 'CloudPhoneType',
        'creditAmount' => 'CreditAmount',
        'creditConfig' => 'CreditConfig',
        'displayConfig' => 'DisplayConfig',
        'imageId' => 'ImageId',
        'instanceName' => 'InstanceName',
        'mobileAgentPackageSpec' => 'MobileAgentPackageSpec',
        'packageSpecId' => 'PackageSpecId',
        'paidCallbackUrl' => 'PaidCallbackUrl',
        'period' => 'Period',
        'periodUnit' => 'PeriodUnit',
        'promotionId' => 'PromotionId',
        'tag' => 'Tag',
        'zoneId' => 'ZoneId',
    ];

    public function validate()
    {
        if (null !== $this->displayConfig) {
            $this->displayConfig->validate();
        }
        if (\is_array($this->tag)) {
            Model::validateArray($this->tag);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->amount) {
            $res['Amount'] = $this->amount;
        }

        if (null !== $this->autoPay) {
            $res['AutoPay'] = $this->autoPay;
        }

        if (null !== $this->autoRenew) {
            $res['AutoRenew'] = $this->autoRenew;
        }

        if (null !== $this->bandwidthPackageId) {
            $res['BandwidthPackageId'] = $this->bandwidthPackageId;
        }

        if (null !== $this->bizRegionId) {
            $res['BizRegionId'] = $this->bizRegionId;
        }

        if (null !== $this->channelCookie) {
            $res['ChannelCookie'] = $this->channelCookie;
        }

        if (null !== $this->cloudPhoneType) {
            $res['CloudPhoneType'] = $this->cloudPhoneType;
        }

        if (null !== $this->creditAmount) {
            $res['CreditAmount'] = $this->creditAmount;
        }

        if (null !== $this->creditConfig) {
            $res['CreditConfig'] = $this->creditConfig;
        }

        if (null !== $this->displayConfig) {
            $res['DisplayConfig'] = null !== $this->displayConfig ? $this->displayConfig->toArray($noStream) : $this->displayConfig;
        }

        if (null !== $this->imageId) {
            $res['ImageId'] = $this->imageId;
        }

        if (null !== $this->instanceName) {
            $res['InstanceName'] = $this->instanceName;
        }

        if (null !== $this->mobileAgentPackageSpec) {
            $res['MobileAgentPackageSpec'] = $this->mobileAgentPackageSpec;
        }

        if (null !== $this->packageSpecId) {
            $res['PackageSpecId'] = $this->packageSpecId;
        }

        if (null !== $this->paidCallbackUrl) {
            $res['PaidCallbackUrl'] = $this->paidCallbackUrl;
        }

        if (null !== $this->period) {
            $res['Period'] = $this->period;
        }

        if (null !== $this->periodUnit) {
            $res['PeriodUnit'] = $this->periodUnit;
        }

        if (null !== $this->promotionId) {
            $res['PromotionId'] = $this->promotionId;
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
        if (isset($map['Amount'])) {
            $model->amount = $map['Amount'];
        }

        if (isset($map['AutoPay'])) {
            $model->autoPay = $map['AutoPay'];
        }

        if (isset($map['AutoRenew'])) {
            $model->autoRenew = $map['AutoRenew'];
        }

        if (isset($map['BandwidthPackageId'])) {
            $model->bandwidthPackageId = $map['BandwidthPackageId'];
        }

        if (isset($map['BizRegionId'])) {
            $model->bizRegionId = $map['BizRegionId'];
        }

        if (isset($map['ChannelCookie'])) {
            $model->channelCookie = $map['ChannelCookie'];
        }

        if (isset($map['CloudPhoneType'])) {
            $model->cloudPhoneType = $map['CloudPhoneType'];
        }

        if (isset($map['CreditAmount'])) {
            $model->creditAmount = $map['CreditAmount'];
        }

        if (isset($map['CreditConfig'])) {
            $model->creditConfig = $map['CreditConfig'];
        }

        if (isset($map['DisplayConfig'])) {
            $model->displayConfig = displayConfig::fromMap($map['DisplayConfig']);
        }

        if (isset($map['ImageId'])) {
            $model->imageId = $map['ImageId'];
        }

        if (isset($map['InstanceName'])) {
            $model->instanceName = $map['InstanceName'];
        }

        if (isset($map['MobileAgentPackageSpec'])) {
            $model->mobileAgentPackageSpec = $map['MobileAgentPackageSpec'];
        }

        if (isset($map['PackageSpecId'])) {
            $model->packageSpecId = $map['PackageSpecId'];
        }

        if (isset($map['PaidCallbackUrl'])) {
            $model->paidCallbackUrl = $map['PaidCallbackUrl'];
        }

        if (isset($map['Period'])) {
            $model->period = $map['Period'];
        }

        if (isset($map['PeriodUnit'])) {
            $model->periodUnit = $map['PeriodUnit'];
        }

        if (isset($map['PromotionId'])) {
            $model->promotionId = $map['PromotionId'];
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

        if (isset($map['ZoneId'])) {
            $model->zoneId = $map['ZoneId'];
        }

        return $model;
    }
}
