<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Vpc\V20160428\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Vpc\V20160428\Models\DescribeVpnConnectionResponseBody\ikeConfig;
use AlibabaCloud\SDK\Vpc\V20160428\Models\DescribeVpnConnectionResponseBody\ipsecConfig;
use AlibabaCloud\SDK\Vpc\V20160428\Models\DescribeVpnConnectionResponseBody\tags;
use AlibabaCloud\SDK\Vpc\V20160428\Models\DescribeVpnConnectionResponseBody\tunnelOptionsSpecification;
use AlibabaCloud\SDK\Vpc\V20160428\Models\DescribeVpnConnectionResponseBody\vcoHealthCheck;
use AlibabaCloud\SDK\Vpc\V20160428\Models\DescribeVpnConnectionResponseBody\vpnBgpConfig;

class DescribeVpnConnectionResponseBody extends Model
{
    /**
     * @var string
     */
    public $adminStatus;

    /**
     * @var string
     */
    public $attachInstanceId;

    /**
     * @var string
     */
    public $attachType;

    /**
     * @var int
     */
    public $autoRecoverAfter;

    /**
     * @var int
     */
    public $createTime;

    /**
     * @var bool
     */
    public $crossAccountAuthorized;

    /**
     * @var string
     */
    public $customerGatewayId;

    /**
     * @var bool
     */
    public $effectImmediately;

    /**
     * @var bool
     */
    public $enableDpd;

    /**
     * @var bool
     */
    public $enableNatTraversal;

    /**
     * @var bool
     */
    public $enableTunnelsBgp;

    /**
     * @var string
     */
    public $featureTag;

    /**
     * @var ikeConfig
     */
    public $ikeConfig;

    /**
     * @var string
     */
    public $internetIp;

    /**
     * @var ipsecConfig
     */
    public $ipsecConfig;

    /**
     * @var string
     */
    public $localIpv6Subnet;

    /**
     * @var string
     */
    public $localSubnet;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $networkType;

    /**
     * @var string
     */
    public $remoteCaCertificate;

    /**
     * @var string
     */
    public $remoteIpv6Subnet;

    /**
     * @var string
     */
    public $remoteSubnet;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $resourceGroupId;

    /**
     * @var string
     */
    public $spec;

    /**
     * @var string
     */
    public $state;

    /**
     * @var string
     */
    public $status;

    /**
     * @var tags
     */
    public $tags;

    /**
     * @var string
     */
    public $transitRouterId;

    /**
     * @var string
     */
    public $transitRouterName;

    /**
     * @var string
     */
    public $tunnelBandwidth;

    /**
     * @var string
     */
    public $tunnelInsideIpVersion;

    /**
     * @var tunnelOptionsSpecification
     */
    public $tunnelOptionsSpecification;

    /**
     * @var vcoHealthCheck
     */
    public $vcoHealthCheck;

    /**
     * @var vpnBgpConfig
     */
    public $vpnBgpConfig;

    /**
     * @var string
     */
    public $vpnConnectionId;

    /**
     * @var string
     */
    public $vpnGatewayId;

    /**
     * @var string
     */
    public $zoneNo;
    protected $_name = [
        'adminStatus' => 'AdminStatus',
        'attachInstanceId' => 'AttachInstanceId',
        'attachType' => 'AttachType',
        'autoRecoverAfter' => 'AutoRecoverAfter',
        'createTime' => 'CreateTime',
        'crossAccountAuthorized' => 'CrossAccountAuthorized',
        'customerGatewayId' => 'CustomerGatewayId',
        'effectImmediately' => 'EffectImmediately',
        'enableDpd' => 'EnableDpd',
        'enableNatTraversal' => 'EnableNatTraversal',
        'enableTunnelsBgp' => 'EnableTunnelsBgp',
        'featureTag' => 'FeatureTag',
        'ikeConfig' => 'IkeConfig',
        'internetIp' => 'InternetIp',
        'ipsecConfig' => 'IpsecConfig',
        'localIpv6Subnet' => 'LocalIpv6Subnet',
        'localSubnet' => 'LocalSubnet',
        'name' => 'Name',
        'networkType' => 'NetworkType',
        'remoteCaCertificate' => 'RemoteCaCertificate',
        'remoteIpv6Subnet' => 'RemoteIpv6Subnet',
        'remoteSubnet' => 'RemoteSubnet',
        'requestId' => 'RequestId',
        'resourceGroupId' => 'ResourceGroupId',
        'spec' => 'Spec',
        'state' => 'State',
        'status' => 'Status',
        'tags' => 'Tags',
        'transitRouterId' => 'TransitRouterId',
        'transitRouterName' => 'TransitRouterName',
        'tunnelBandwidth' => 'TunnelBandwidth',
        'tunnelInsideIpVersion' => 'TunnelInsideIpVersion',
        'tunnelOptionsSpecification' => 'TunnelOptionsSpecification',
        'vcoHealthCheck' => 'VcoHealthCheck',
        'vpnBgpConfig' => 'VpnBgpConfig',
        'vpnConnectionId' => 'VpnConnectionId',
        'vpnGatewayId' => 'VpnGatewayId',
        'zoneNo' => 'ZoneNo',
    ];

    public function validate()
    {
        if (null !== $this->ikeConfig) {
            $this->ikeConfig->validate();
        }
        if (null !== $this->ipsecConfig) {
            $this->ipsecConfig->validate();
        }
        if (null !== $this->tags) {
            $this->tags->validate();
        }
        if (null !== $this->tunnelOptionsSpecification) {
            $this->tunnelOptionsSpecification->validate();
        }
        if (null !== $this->vcoHealthCheck) {
            $this->vcoHealthCheck->validate();
        }
        if (null !== $this->vpnBgpConfig) {
            $this->vpnBgpConfig->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->adminStatus) {
            $res['AdminStatus'] = $this->adminStatus;
        }

        if (null !== $this->attachInstanceId) {
            $res['AttachInstanceId'] = $this->attachInstanceId;
        }

        if (null !== $this->attachType) {
            $res['AttachType'] = $this->attachType;
        }

        if (null !== $this->autoRecoverAfter) {
            $res['AutoRecoverAfter'] = $this->autoRecoverAfter;
        }

        if (null !== $this->createTime) {
            $res['CreateTime'] = $this->createTime;
        }

        if (null !== $this->crossAccountAuthorized) {
            $res['CrossAccountAuthorized'] = $this->crossAccountAuthorized;
        }

        if (null !== $this->customerGatewayId) {
            $res['CustomerGatewayId'] = $this->customerGatewayId;
        }

        if (null !== $this->effectImmediately) {
            $res['EffectImmediately'] = $this->effectImmediately;
        }

        if (null !== $this->enableDpd) {
            $res['EnableDpd'] = $this->enableDpd;
        }

        if (null !== $this->enableNatTraversal) {
            $res['EnableNatTraversal'] = $this->enableNatTraversal;
        }

        if (null !== $this->enableTunnelsBgp) {
            $res['EnableTunnelsBgp'] = $this->enableTunnelsBgp;
        }

        if (null !== $this->featureTag) {
            $res['FeatureTag'] = $this->featureTag;
        }

        if (null !== $this->ikeConfig) {
            $res['IkeConfig'] = null !== $this->ikeConfig ? $this->ikeConfig->toArray($noStream) : $this->ikeConfig;
        }

        if (null !== $this->internetIp) {
            $res['InternetIp'] = $this->internetIp;
        }

        if (null !== $this->ipsecConfig) {
            $res['IpsecConfig'] = null !== $this->ipsecConfig ? $this->ipsecConfig->toArray($noStream) : $this->ipsecConfig;
        }

        if (null !== $this->localIpv6Subnet) {
            $res['LocalIpv6Subnet'] = $this->localIpv6Subnet;
        }

        if (null !== $this->localSubnet) {
            $res['LocalSubnet'] = $this->localSubnet;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->networkType) {
            $res['NetworkType'] = $this->networkType;
        }

        if (null !== $this->remoteCaCertificate) {
            $res['RemoteCaCertificate'] = $this->remoteCaCertificate;
        }

        if (null !== $this->remoteIpv6Subnet) {
            $res['RemoteIpv6Subnet'] = $this->remoteIpv6Subnet;
        }

        if (null !== $this->remoteSubnet) {
            $res['RemoteSubnet'] = $this->remoteSubnet;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->resourceGroupId) {
            $res['ResourceGroupId'] = $this->resourceGroupId;
        }

        if (null !== $this->spec) {
            $res['Spec'] = $this->spec;
        }

        if (null !== $this->state) {
            $res['State'] = $this->state;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->tags) {
            $res['Tags'] = null !== $this->tags ? $this->tags->toArray($noStream) : $this->tags;
        }

        if (null !== $this->transitRouterId) {
            $res['TransitRouterId'] = $this->transitRouterId;
        }

        if (null !== $this->transitRouterName) {
            $res['TransitRouterName'] = $this->transitRouterName;
        }

        if (null !== $this->tunnelBandwidth) {
            $res['TunnelBandwidth'] = $this->tunnelBandwidth;
        }

        if (null !== $this->tunnelInsideIpVersion) {
            $res['TunnelInsideIpVersion'] = $this->tunnelInsideIpVersion;
        }

        if (null !== $this->tunnelOptionsSpecification) {
            $res['TunnelOptionsSpecification'] = null !== $this->tunnelOptionsSpecification ? $this->tunnelOptionsSpecification->toArray($noStream) : $this->tunnelOptionsSpecification;
        }

        if (null !== $this->vcoHealthCheck) {
            $res['VcoHealthCheck'] = null !== $this->vcoHealthCheck ? $this->vcoHealthCheck->toArray($noStream) : $this->vcoHealthCheck;
        }

        if (null !== $this->vpnBgpConfig) {
            $res['VpnBgpConfig'] = null !== $this->vpnBgpConfig ? $this->vpnBgpConfig->toArray($noStream) : $this->vpnBgpConfig;
        }

        if (null !== $this->vpnConnectionId) {
            $res['VpnConnectionId'] = $this->vpnConnectionId;
        }

        if (null !== $this->vpnGatewayId) {
            $res['VpnGatewayId'] = $this->vpnGatewayId;
        }

        if (null !== $this->zoneNo) {
            $res['ZoneNo'] = $this->zoneNo;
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
        if (isset($map['AdminStatus'])) {
            $model->adminStatus = $map['AdminStatus'];
        }

        if (isset($map['AttachInstanceId'])) {
            $model->attachInstanceId = $map['AttachInstanceId'];
        }

        if (isset($map['AttachType'])) {
            $model->attachType = $map['AttachType'];
        }

        if (isset($map['AutoRecoverAfter'])) {
            $model->autoRecoverAfter = $map['AutoRecoverAfter'];
        }

        if (isset($map['CreateTime'])) {
            $model->createTime = $map['CreateTime'];
        }

        if (isset($map['CrossAccountAuthorized'])) {
            $model->crossAccountAuthorized = $map['CrossAccountAuthorized'];
        }

        if (isset($map['CustomerGatewayId'])) {
            $model->customerGatewayId = $map['CustomerGatewayId'];
        }

        if (isset($map['EffectImmediately'])) {
            $model->effectImmediately = $map['EffectImmediately'];
        }

        if (isset($map['EnableDpd'])) {
            $model->enableDpd = $map['EnableDpd'];
        }

        if (isset($map['EnableNatTraversal'])) {
            $model->enableNatTraversal = $map['EnableNatTraversal'];
        }

        if (isset($map['EnableTunnelsBgp'])) {
            $model->enableTunnelsBgp = $map['EnableTunnelsBgp'];
        }

        if (isset($map['FeatureTag'])) {
            $model->featureTag = $map['FeatureTag'];
        }

        if (isset($map['IkeConfig'])) {
            $model->ikeConfig = ikeConfig::fromMap($map['IkeConfig']);
        }

        if (isset($map['InternetIp'])) {
            $model->internetIp = $map['InternetIp'];
        }

        if (isset($map['IpsecConfig'])) {
            $model->ipsecConfig = ipsecConfig::fromMap($map['IpsecConfig']);
        }

        if (isset($map['LocalIpv6Subnet'])) {
            $model->localIpv6Subnet = $map['LocalIpv6Subnet'];
        }

        if (isset($map['LocalSubnet'])) {
            $model->localSubnet = $map['LocalSubnet'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['NetworkType'])) {
            $model->networkType = $map['NetworkType'];
        }

        if (isset($map['RemoteCaCertificate'])) {
            $model->remoteCaCertificate = $map['RemoteCaCertificate'];
        }

        if (isset($map['RemoteIpv6Subnet'])) {
            $model->remoteIpv6Subnet = $map['RemoteIpv6Subnet'];
        }

        if (isset($map['RemoteSubnet'])) {
            $model->remoteSubnet = $map['RemoteSubnet'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['ResourceGroupId'])) {
            $model->resourceGroupId = $map['ResourceGroupId'];
        }

        if (isset($map['Spec'])) {
            $model->spec = $map['Spec'];
        }

        if (isset($map['State'])) {
            $model->state = $map['State'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Tags'])) {
            $model->tags = tags::fromMap($map['Tags']);
        }

        if (isset($map['TransitRouterId'])) {
            $model->transitRouterId = $map['TransitRouterId'];
        }

        if (isset($map['TransitRouterName'])) {
            $model->transitRouterName = $map['TransitRouterName'];
        }

        if (isset($map['TunnelBandwidth'])) {
            $model->tunnelBandwidth = $map['TunnelBandwidth'];
        }

        if (isset($map['TunnelInsideIpVersion'])) {
            $model->tunnelInsideIpVersion = $map['TunnelInsideIpVersion'];
        }

        if (isset($map['TunnelOptionsSpecification'])) {
            $model->tunnelOptionsSpecification = tunnelOptionsSpecification::fromMap($map['TunnelOptionsSpecification']);
        }

        if (isset($map['VcoHealthCheck'])) {
            $model->vcoHealthCheck = vcoHealthCheck::fromMap($map['VcoHealthCheck']);
        }

        if (isset($map['VpnBgpConfig'])) {
            $model->vpnBgpConfig = vpnBgpConfig::fromMap($map['VpnBgpConfig']);
        }

        if (isset($map['VpnConnectionId'])) {
            $model->vpnConnectionId = $map['VpnConnectionId'];
        }

        if (isset($map['VpnGatewayId'])) {
            $model->vpnGatewayId = $map['VpnGatewayId'];
        }

        if (isset($map['ZoneNo'])) {
            $model->zoneNo = $map['ZoneNo'];
        }

        return $model;
    }
}
