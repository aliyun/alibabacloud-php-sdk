<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Eventbridge\V20200401\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkHttpsParameters\body;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkHttpsParameters\tlsCaCertId;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkHttpsParameters\tlsClientCertId;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkHttpsParameters\tlsEnabled;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkHttpsParameters\tlsProtocols;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkHttpsParameters\tlsRoleName;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkHttpsParameters\tlsVerifyHostname;
use AlibabaCloud\SDK\Eventbridge\V20200401\Models\SinkHttpsParameters\URL;

class SinkHttpsParameters extends Model
{
    /**
     * @var body
     */
    public $body;

    /**
     * @var string
     */
    public $method;

    /**
     * @var string
     */
    public $networkType;

    /**
     * @var string
     */
    public $securityGroupId;

    /**
     * @var tlsCaCertId
     */
    public $tlsCaCertId;

    /**
     * @var tlsClientCertId
     */
    public $tlsClientCertId;

    /**
     * @var tlsEnabled
     */
    public $tlsEnabled;

    /**
     * @var tlsProtocols
     */
    public $tlsProtocols;

    /**
     * @var tlsRoleName
     */
    public $tlsRoleName;

    /**
     * @var tlsVerifyHostname
     */
    public $tlsVerifyHostname;

    /**
     * @var string
     */
    public $token;

    /**
     * @var URL
     */
    public $URL;

    /**
     * @var string
     */
    public $vSwitchIds;

    /**
     * @var string
     */
    public $vpcId;
    protected $_name = [
        'body' => 'Body',
        'method' => 'Method',
        'networkType' => 'NetworkType',
        'securityGroupId' => 'SecurityGroupId',
        'tlsCaCertId' => 'TlsCaCertId',
        'tlsClientCertId' => 'TlsClientCertId',
        'tlsEnabled' => 'TlsEnabled',
        'tlsProtocols' => 'TlsProtocols',
        'tlsRoleName' => 'TlsRoleName',
        'tlsVerifyHostname' => 'TlsVerifyHostname',
        'token' => 'Token',
        'URL' => 'URL',
        'vSwitchIds' => 'VSwitchIds',
        'vpcId' => 'VpcId',
    ];

    public function validate()
    {
        if (null !== $this->body) {
            $this->body->validate();
        }
        if (null !== $this->tlsCaCertId) {
            $this->tlsCaCertId->validate();
        }
        if (null !== $this->tlsClientCertId) {
            $this->tlsClientCertId->validate();
        }
        if (null !== $this->tlsEnabled) {
            $this->tlsEnabled->validate();
        }
        if (null !== $this->tlsProtocols) {
            $this->tlsProtocols->validate();
        }
        if (null !== $this->tlsRoleName) {
            $this->tlsRoleName->validate();
        }
        if (null !== $this->tlsVerifyHostname) {
            $this->tlsVerifyHostname->validate();
        }
        if (null !== $this->URL) {
            $this->URL->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->body) {
            $res['Body'] = null !== $this->body ? $this->body->toArray($noStream) : $this->body;
        }

        if (null !== $this->method) {
            $res['Method'] = $this->method;
        }

        if (null !== $this->networkType) {
            $res['NetworkType'] = $this->networkType;
        }

        if (null !== $this->securityGroupId) {
            $res['SecurityGroupId'] = $this->securityGroupId;
        }

        if (null !== $this->tlsCaCertId) {
            $res['TlsCaCertId'] = null !== $this->tlsCaCertId ? $this->tlsCaCertId->toArray($noStream) : $this->tlsCaCertId;
        }

        if (null !== $this->tlsClientCertId) {
            $res['TlsClientCertId'] = null !== $this->tlsClientCertId ? $this->tlsClientCertId->toArray($noStream) : $this->tlsClientCertId;
        }

        if (null !== $this->tlsEnabled) {
            $res['TlsEnabled'] = null !== $this->tlsEnabled ? $this->tlsEnabled->toArray($noStream) : $this->tlsEnabled;
        }

        if (null !== $this->tlsProtocols) {
            $res['TlsProtocols'] = null !== $this->tlsProtocols ? $this->tlsProtocols->toArray($noStream) : $this->tlsProtocols;
        }

        if (null !== $this->tlsRoleName) {
            $res['TlsRoleName'] = null !== $this->tlsRoleName ? $this->tlsRoleName->toArray($noStream) : $this->tlsRoleName;
        }

        if (null !== $this->tlsVerifyHostname) {
            $res['TlsVerifyHostname'] = null !== $this->tlsVerifyHostname ? $this->tlsVerifyHostname->toArray($noStream) : $this->tlsVerifyHostname;
        }

        if (null !== $this->token) {
            $res['Token'] = $this->token;
        }

        if (null !== $this->URL) {
            $res['URL'] = null !== $this->URL ? $this->URL->toArray($noStream) : $this->URL;
        }

        if (null !== $this->vSwitchIds) {
            $res['VSwitchIds'] = $this->vSwitchIds;
        }

        if (null !== $this->vpcId) {
            $res['VpcId'] = $this->vpcId;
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
        if (isset($map['Body'])) {
            $model->body = body::fromMap($map['Body']);
        }

        if (isset($map['Method'])) {
            $model->method = $map['Method'];
        }

        if (isset($map['NetworkType'])) {
            $model->networkType = $map['NetworkType'];
        }

        if (isset($map['SecurityGroupId'])) {
            $model->securityGroupId = $map['SecurityGroupId'];
        }

        if (isset($map['TlsCaCertId'])) {
            $model->tlsCaCertId = tlsCaCertId::fromMap($map['TlsCaCertId']);
        }

        if (isset($map['TlsClientCertId'])) {
            $model->tlsClientCertId = tlsClientCertId::fromMap($map['TlsClientCertId']);
        }

        if (isset($map['TlsEnabled'])) {
            $model->tlsEnabled = tlsEnabled::fromMap($map['TlsEnabled']);
        }

        if (isset($map['TlsProtocols'])) {
            $model->tlsProtocols = tlsProtocols::fromMap($map['TlsProtocols']);
        }

        if (isset($map['TlsRoleName'])) {
            $model->tlsRoleName = tlsRoleName::fromMap($map['TlsRoleName']);
        }

        if (isset($map['TlsVerifyHostname'])) {
            $model->tlsVerifyHostname = tlsVerifyHostname::fromMap($map['TlsVerifyHostname']);
        }

        if (isset($map['Token'])) {
            $model->token = $map['Token'];
        }

        if (isset($map['URL'])) {
            $model->URL = URL::fromMap($map['URL']);
        }

        if (isset($map['VSwitchIds'])) {
            $model->vSwitchIds = $map['VSwitchIds'];
        }

        if (isset($map['VpcId'])) {
            $model->vpcId = $map['VpcId'];
        }

        return $model;
    }
}
