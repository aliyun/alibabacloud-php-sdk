<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Vpc\V20160428\Models\DescribeVpnConnectionsResponseBody\vpnConnections\vpnConnection\tunnelOptionsSpecification\tunnelOptions;

use AlibabaCloud\Dara\Model;

class tunnelBgpConfig extends Model
{
    /**
     * @var string
     */
    public $bgpStatus;

    /**
     * @var string
     */
    public $localAsn;

    /**
     * @var string
     */
    public $localBgpIp;

    /**
     * @var string
     */
    public $localBgpIpv6;

    /**
     * @var string
     */
    public $peerAsn;

    /**
     * @var string
     */
    public $peerBgpIp;

    /**
     * @var string
     */
    public $peerBgpIpv6;

    /**
     * @var string
     */
    public $tunnelCidr;

    /**
     * @var string
     */
    public $tunnelIpv6Cidr;
    protected $_name = [
        'bgpStatus' => 'BgpStatus',
        'localAsn' => 'LocalAsn',
        'localBgpIp' => 'LocalBgpIp',
        'localBgpIpv6' => 'LocalBgpIpv6',
        'peerAsn' => 'PeerAsn',
        'peerBgpIp' => 'PeerBgpIp',
        'peerBgpIpv6' => 'PeerBgpIpv6',
        'tunnelCidr' => 'TunnelCidr',
        'tunnelIpv6Cidr' => 'TunnelIpv6Cidr',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bgpStatus) {
            $res['BgpStatus'] = $this->bgpStatus;
        }

        if (null !== $this->localAsn) {
            $res['LocalAsn'] = $this->localAsn;
        }

        if (null !== $this->localBgpIp) {
            $res['LocalBgpIp'] = $this->localBgpIp;
        }

        if (null !== $this->localBgpIpv6) {
            $res['LocalBgpIpv6'] = $this->localBgpIpv6;
        }

        if (null !== $this->peerAsn) {
            $res['PeerAsn'] = $this->peerAsn;
        }

        if (null !== $this->peerBgpIp) {
            $res['PeerBgpIp'] = $this->peerBgpIp;
        }

        if (null !== $this->peerBgpIpv6) {
            $res['PeerBgpIpv6'] = $this->peerBgpIpv6;
        }

        if (null !== $this->tunnelCidr) {
            $res['TunnelCidr'] = $this->tunnelCidr;
        }

        if (null !== $this->tunnelIpv6Cidr) {
            $res['TunnelIpv6Cidr'] = $this->tunnelIpv6Cidr;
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
        if (isset($map['BgpStatus'])) {
            $model->bgpStatus = $map['BgpStatus'];
        }

        if (isset($map['LocalAsn'])) {
            $model->localAsn = $map['LocalAsn'];
        }

        if (isset($map['LocalBgpIp'])) {
            $model->localBgpIp = $map['LocalBgpIp'];
        }

        if (isset($map['LocalBgpIpv6'])) {
            $model->localBgpIpv6 = $map['LocalBgpIpv6'];
        }

        if (isset($map['PeerAsn'])) {
            $model->peerAsn = $map['PeerAsn'];
        }

        if (isset($map['PeerBgpIp'])) {
            $model->peerBgpIp = $map['PeerBgpIp'];
        }

        if (isset($map['PeerBgpIpv6'])) {
            $model->peerBgpIpv6 = $map['PeerBgpIpv6'];
        }

        if (isset($map['TunnelCidr'])) {
            $model->tunnelCidr = $map['TunnelCidr'];
        }

        if (isset($map['TunnelIpv6Cidr'])) {
            $model->tunnelIpv6Cidr = $map['TunnelIpv6Cidr'];
        }

        return $model;
    }
}
