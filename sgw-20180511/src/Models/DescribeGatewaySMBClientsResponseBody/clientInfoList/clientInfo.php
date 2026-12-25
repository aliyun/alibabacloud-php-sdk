<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sgw\V20180511\Models\DescribeGatewaySMBClientsResponseBody\clientInfoList;

use AlibabaCloud\Dara\Model;

class clientInfo extends Model
{
    /**
     * @var string
     */
    public $clientIpAddr;

    /**
     * @var string
     */
    public $group;

    /**
     * @var string
     */
    public $protocolVersion;

    /**
     * @var string
     */
    public $signing;

    /**
     * @var string
     */
    public $username;
    protected $_name = [
        'clientIpAddr' => 'ClientIpAddr',
        'group' => 'Group',
        'protocolVersion' => 'ProtocolVersion',
        'signing' => 'Signing',
        'username' => 'Username',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientIpAddr) {
            $res['ClientIpAddr'] = $this->clientIpAddr;
        }

        if (null !== $this->group) {
            $res['Group'] = $this->group;
        }

        if (null !== $this->protocolVersion) {
            $res['ProtocolVersion'] = $this->protocolVersion;
        }

        if (null !== $this->signing) {
            $res['Signing'] = $this->signing;
        }

        if (null !== $this->username) {
            $res['Username'] = $this->username;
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
        if (isset($map['ClientIpAddr'])) {
            $model->clientIpAddr = $map['ClientIpAddr'];
        }

        if (isset($map['Group'])) {
            $model->group = $map['Group'];
        }

        if (isset($map['ProtocolVersion'])) {
            $model->protocolVersion = $map['ProtocolVersion'];
        }

        if (isset($map['Signing'])) {
            $model->signing = $map['Signing'];
        }

        if (isset($map['Username'])) {
            $model->username = $map['Username'];
        }

        return $model;
    }
}
