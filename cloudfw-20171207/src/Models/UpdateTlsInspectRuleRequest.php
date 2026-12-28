<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudfw\V20171207\Models;

use AlibabaCloud\Dara\Model;

class UpdateTlsInspectRuleRequest extends Model
{
    /**
     * @var string
     */
    public $caCertId;

    /**
     * @var string
     */
    public $certVerifyMode;

    /**
     * @var bool
     */
    public $clearDomains;

    /**
     * @var string
     */
    public $domainMatchMode;

    /**
     * @var string[]
     */
    public $domains;

    /**
     * @var string
     */
    public $echAction;

    /**
     * @var bool
     */
    public $excludeBuiltInDomains;

    /**
     * @var string
     */
    public $handshakeFailBypassTtl;

    /**
     * @var string
     */
    public $handshakeFailPolicy;

    /**
     * @var string
     */
    public $inspectMode;

    /**
     * @var string
     */
    public $sniVerifyMode;

    /**
     * @var string
     */
    public $tlsInspectRuleDescription;

    /**
     * @var string
     */
    public $tlsInspectRuleId;

    /**
     * @var string
     */
    public $tlsInspectRuleName;

    /**
     * @var string
     */
    public $tlsInspectRuleStatus;
    protected $_name = [
        'caCertId' => 'CaCertId',
        'certVerifyMode' => 'CertVerifyMode',
        'clearDomains' => 'ClearDomains',
        'domainMatchMode' => 'DomainMatchMode',
        'domains' => 'Domains',
        'echAction' => 'EchAction',
        'excludeBuiltInDomains' => 'ExcludeBuiltInDomains',
        'handshakeFailBypassTtl' => 'HandshakeFailBypassTtl',
        'handshakeFailPolicy' => 'HandshakeFailPolicy',
        'inspectMode' => 'InspectMode',
        'sniVerifyMode' => 'SniVerifyMode',
        'tlsInspectRuleDescription' => 'TlsInspectRuleDescription',
        'tlsInspectRuleId' => 'TlsInspectRuleId',
        'tlsInspectRuleName' => 'TlsInspectRuleName',
        'tlsInspectRuleStatus' => 'TlsInspectRuleStatus',
    ];

    public function validate()
    {
        if (\is_array($this->domains)) {
            Model::validateArray($this->domains);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->caCertId) {
            $res['CaCertId'] = $this->caCertId;
        }

        if (null !== $this->certVerifyMode) {
            $res['CertVerifyMode'] = $this->certVerifyMode;
        }

        if (null !== $this->clearDomains) {
            $res['ClearDomains'] = $this->clearDomains;
        }

        if (null !== $this->domainMatchMode) {
            $res['DomainMatchMode'] = $this->domainMatchMode;
        }

        if (null !== $this->domains) {
            if (\is_array($this->domains)) {
                $res['Domains'] = [];
                $n1 = 0;
                foreach ($this->domains as $item1) {
                    $res['Domains'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->echAction) {
            $res['EchAction'] = $this->echAction;
        }

        if (null !== $this->excludeBuiltInDomains) {
            $res['ExcludeBuiltInDomains'] = $this->excludeBuiltInDomains;
        }

        if (null !== $this->handshakeFailBypassTtl) {
            $res['HandshakeFailBypassTtl'] = $this->handshakeFailBypassTtl;
        }

        if (null !== $this->handshakeFailPolicy) {
            $res['HandshakeFailPolicy'] = $this->handshakeFailPolicy;
        }

        if (null !== $this->inspectMode) {
            $res['InspectMode'] = $this->inspectMode;
        }

        if (null !== $this->sniVerifyMode) {
            $res['SniVerifyMode'] = $this->sniVerifyMode;
        }

        if (null !== $this->tlsInspectRuleDescription) {
            $res['TlsInspectRuleDescription'] = $this->tlsInspectRuleDescription;
        }

        if (null !== $this->tlsInspectRuleId) {
            $res['TlsInspectRuleId'] = $this->tlsInspectRuleId;
        }

        if (null !== $this->tlsInspectRuleName) {
            $res['TlsInspectRuleName'] = $this->tlsInspectRuleName;
        }

        if (null !== $this->tlsInspectRuleStatus) {
            $res['TlsInspectRuleStatus'] = $this->tlsInspectRuleStatus;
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
        if (isset($map['CaCertId'])) {
            $model->caCertId = $map['CaCertId'];
        }

        if (isset($map['CertVerifyMode'])) {
            $model->certVerifyMode = $map['CertVerifyMode'];
        }

        if (isset($map['ClearDomains'])) {
            $model->clearDomains = $map['ClearDomains'];
        }

        if (isset($map['DomainMatchMode'])) {
            $model->domainMatchMode = $map['DomainMatchMode'];
        }

        if (isset($map['Domains'])) {
            if (!empty($map['Domains'])) {
                $model->domains = [];
                $n1 = 0;
                foreach ($map['Domains'] as $item1) {
                    $model->domains[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['EchAction'])) {
            $model->echAction = $map['EchAction'];
        }

        if (isset($map['ExcludeBuiltInDomains'])) {
            $model->excludeBuiltInDomains = $map['ExcludeBuiltInDomains'];
        }

        if (isset($map['HandshakeFailBypassTtl'])) {
            $model->handshakeFailBypassTtl = $map['HandshakeFailBypassTtl'];
        }

        if (isset($map['HandshakeFailPolicy'])) {
            $model->handshakeFailPolicy = $map['HandshakeFailPolicy'];
        }

        if (isset($map['InspectMode'])) {
            $model->inspectMode = $map['InspectMode'];
        }

        if (isset($map['SniVerifyMode'])) {
            $model->sniVerifyMode = $map['SniVerifyMode'];
        }

        if (isset($map['TlsInspectRuleDescription'])) {
            $model->tlsInspectRuleDescription = $map['TlsInspectRuleDescription'];
        }

        if (isset($map['TlsInspectRuleId'])) {
            $model->tlsInspectRuleId = $map['TlsInspectRuleId'];
        }

        if (isset($map['TlsInspectRuleName'])) {
            $model->tlsInspectRuleName = $map['TlsInspectRuleName'];
        }

        if (isset($map['TlsInspectRuleStatus'])) {
            $model->tlsInspectRuleStatus = $map['TlsInspectRuleStatus'];
        }

        return $model;
    }
}
