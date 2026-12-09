<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Csas\V20230120\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Csas\V20230120\Models\UpdatePrivateAccessApplicationShrinkRequest\portRanges;

class UpdatePrivateAccessApplicationShrinkRequest extends Model
{
    /**
     * @var AddressGroup[]
     */
    public $addressGroups;

    /**
     * @var string[]
     */
    public $addresses;

    /**
     * @var string
     */
    public $applicationId;

    /**
     * @var string
     */
    public $configMode;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $healthCheckConfigShrink;

    /**
     * @var string
     */
    public $healthCheckMode;

    /**
     * @var string
     */
    public $l7ConfigShrink;

    /**
     * @var string
     */
    public $l7ProxyDomainAutomaticPrefix;

    /**
     * @var string
     */
    public $l7ProxyDomainCustom;

    /**
     * @var string
     */
    public $l7ProxyDomainPrivate;

    /**
     * @var string
     */
    public $modifyType;

    /**
     * @var string
     */
    public $name;

    /**
     * @var portRanges[]
     */
    public $portRanges;

    /**
     * @var string
     */
    public $portalDisplayShrink;

    /**
     * @var string
     */
    public $protocol;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string[]
     */
    public $tagIds;

    /**
     * @var string
     */
    public $unauthorizedAccessConfigShrink;
    protected $_name = [
        'addressGroups' => 'AddressGroups',
        'addresses' => 'Addresses',
        'applicationId' => 'ApplicationId',
        'configMode' => 'ConfigMode',
        'description' => 'Description',
        'healthCheckConfigShrink' => 'HealthCheckConfig',
        'healthCheckMode' => 'HealthCheckMode',
        'l7ConfigShrink' => 'L7Config',
        'l7ProxyDomainAutomaticPrefix' => 'L7ProxyDomainAutomaticPrefix',
        'l7ProxyDomainCustom' => 'L7ProxyDomainCustom',
        'l7ProxyDomainPrivate' => 'L7ProxyDomainPrivate',
        'modifyType' => 'ModifyType',
        'name' => 'Name',
        'portRanges' => 'PortRanges',
        'portalDisplayShrink' => 'PortalDisplay',
        'protocol' => 'Protocol',
        'status' => 'Status',
        'tagIds' => 'TagIds',
        'unauthorizedAccessConfigShrink' => 'UnauthorizedAccessConfig',
    ];

    public function validate()
    {
        if (\is_array($this->addressGroups)) {
            Model::validateArray($this->addressGroups);
        }
        if (\is_array($this->addresses)) {
            Model::validateArray($this->addresses);
        }
        if (\is_array($this->portRanges)) {
            Model::validateArray($this->portRanges);
        }
        if (\is_array($this->tagIds)) {
            Model::validateArray($this->tagIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->addressGroups) {
            if (\is_array($this->addressGroups)) {
                $res['AddressGroups'] = [];
                $n1 = 0;
                foreach ($this->addressGroups as $item1) {
                    $res['AddressGroups'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->addresses) {
            if (\is_array($this->addresses)) {
                $res['Addresses'] = [];
                $n1 = 0;
                foreach ($this->addresses as $item1) {
                    $res['Addresses'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->applicationId) {
            $res['ApplicationId'] = $this->applicationId;
        }

        if (null !== $this->configMode) {
            $res['ConfigMode'] = $this->configMode;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->healthCheckConfigShrink) {
            $res['HealthCheckConfig'] = $this->healthCheckConfigShrink;
        }

        if (null !== $this->healthCheckMode) {
            $res['HealthCheckMode'] = $this->healthCheckMode;
        }

        if (null !== $this->l7ConfigShrink) {
            $res['L7Config'] = $this->l7ConfigShrink;
        }

        if (null !== $this->l7ProxyDomainAutomaticPrefix) {
            $res['L7ProxyDomainAutomaticPrefix'] = $this->l7ProxyDomainAutomaticPrefix;
        }

        if (null !== $this->l7ProxyDomainCustom) {
            $res['L7ProxyDomainCustom'] = $this->l7ProxyDomainCustom;
        }

        if (null !== $this->l7ProxyDomainPrivate) {
            $res['L7ProxyDomainPrivate'] = $this->l7ProxyDomainPrivate;
        }

        if (null !== $this->modifyType) {
            $res['ModifyType'] = $this->modifyType;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->portRanges) {
            if (\is_array($this->portRanges)) {
                $res['PortRanges'] = [];
                $n1 = 0;
                foreach ($this->portRanges as $item1) {
                    $res['PortRanges'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->portalDisplayShrink) {
            $res['PortalDisplay'] = $this->portalDisplayShrink;
        }

        if (null !== $this->protocol) {
            $res['Protocol'] = $this->protocol;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->tagIds) {
            if (\is_array($this->tagIds)) {
                $res['TagIds'] = [];
                $n1 = 0;
                foreach ($this->tagIds as $item1) {
                    $res['TagIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->unauthorizedAccessConfigShrink) {
            $res['UnauthorizedAccessConfig'] = $this->unauthorizedAccessConfigShrink;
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
        if (isset($map['AddressGroups'])) {
            if (!empty($map['AddressGroups'])) {
                $model->addressGroups = [];
                $n1 = 0;
                foreach ($map['AddressGroups'] as $item1) {
                    $model->addressGroups[$n1] = AddressGroup::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Addresses'])) {
            if (!empty($map['Addresses'])) {
                $model->addresses = [];
                $n1 = 0;
                foreach ($map['Addresses'] as $item1) {
                    $model->addresses[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ApplicationId'])) {
            $model->applicationId = $map['ApplicationId'];
        }

        if (isset($map['ConfigMode'])) {
            $model->configMode = $map['ConfigMode'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['HealthCheckConfig'])) {
            $model->healthCheckConfigShrink = $map['HealthCheckConfig'];
        }

        if (isset($map['HealthCheckMode'])) {
            $model->healthCheckMode = $map['HealthCheckMode'];
        }

        if (isset($map['L7Config'])) {
            $model->l7ConfigShrink = $map['L7Config'];
        }

        if (isset($map['L7ProxyDomainAutomaticPrefix'])) {
            $model->l7ProxyDomainAutomaticPrefix = $map['L7ProxyDomainAutomaticPrefix'];
        }

        if (isset($map['L7ProxyDomainCustom'])) {
            $model->l7ProxyDomainCustom = $map['L7ProxyDomainCustom'];
        }

        if (isset($map['L7ProxyDomainPrivate'])) {
            $model->l7ProxyDomainPrivate = $map['L7ProxyDomainPrivate'];
        }

        if (isset($map['ModifyType'])) {
            $model->modifyType = $map['ModifyType'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['PortRanges'])) {
            if (!empty($map['PortRanges'])) {
                $model->portRanges = [];
                $n1 = 0;
                foreach ($map['PortRanges'] as $item1) {
                    $model->portRanges[$n1] = portRanges::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['PortalDisplay'])) {
            $model->portalDisplayShrink = $map['PortalDisplay'];
        }

        if (isset($map['Protocol'])) {
            $model->protocol = $map['Protocol'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TagIds'])) {
            if (!empty($map['TagIds'])) {
                $model->tagIds = [];
                $n1 = 0;
                foreach ($map['TagIds'] as $item1) {
                    $model->tagIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['UnauthorizedAccessConfig'])) {
            $model->unauthorizedAccessConfigShrink = $map['UnauthorizedAccessConfig'];
        }

        return $model;
    }
}
