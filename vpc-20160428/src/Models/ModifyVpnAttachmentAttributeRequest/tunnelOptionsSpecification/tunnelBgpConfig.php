<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Vpc\V20160428\Models\ModifyVpnAttachmentAttributeRequest\tunnelOptionsSpecification;

use AlibabaCloud\Dara\Model;

class tunnelBgpConfig extends Model
{
    /**
     * @var int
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
    public $tunnelCidr;

    /**
     * @var string
     */
    public $tunnelIpv6Cidr;
    protected $_name = [
        'localAsn' => 'LocalAsn',
        'localBgpIp' => 'LocalBgpIp',
        'localBgpIpv6' => 'LocalBgpIpv6',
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
        if (null !== $this->localAsn) {
            $res['LocalAsn'] = $this->localAsn;
        }

        if (null !== $this->localBgpIp) {
            $res['LocalBgpIp'] = $this->localBgpIp;
        }

        if (null !== $this->localBgpIpv6) {
            $res['LocalBgpIpv6'] = $this->localBgpIpv6;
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
        if (isset($map['LocalAsn'])) {
            $model->localAsn = $map['LocalAsn'];
        }

        if (isset($map['LocalBgpIp'])) {
            $model->localBgpIp = $map['LocalBgpIp'];
        }

        if (isset($map['LocalBgpIpv6'])) {
            $model->localBgpIpv6 = $map['LocalBgpIpv6'];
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
