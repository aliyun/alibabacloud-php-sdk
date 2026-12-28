<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudfw\V20171207\Models\ListTlsInspectRulesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cloudfw\V20171207\Models\ListTlsInspectRulesResponseBody\tlsInspectRules\associationFirewalls;

class tlsInspectRules extends Model
{
    /**
     * @var int
     */
    public $aliUid;

    /**
     * @var associationFirewalls[]
     */
    public $associationFirewalls;

    /**
     * @var string
     */
    public $caCertId;

    /**
     * @var string
     */
    public $certVerifyMode;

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
     * @var int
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
     * @var int
     */
    public $modifyTime;

    /**
     * @var string
     */
    public $product;

    /**
     * @var string
     */
    public $sniVerifyMode;

    /**
     * @var string[]
     */
    public $source;

    /**
     * @var int
     */
    public $spreadCnt;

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
        'aliUid' => 'AliUid',
        'associationFirewalls' => 'AssociationFirewalls',
        'caCertId' => 'CaCertId',
        'certVerifyMode' => 'CertVerifyMode',
        'domainMatchMode' => 'DomainMatchMode',
        'domains' => 'Domains',
        'echAction' => 'EchAction',
        'excludeBuiltInDomains' => 'ExcludeBuiltInDomains',
        'handshakeFailBypassTtl' => 'HandshakeFailBypassTtl',
        'handshakeFailPolicy' => 'HandshakeFailPolicy',
        'inspectMode' => 'InspectMode',
        'modifyTime' => 'ModifyTime',
        'product' => 'Product',
        'sniVerifyMode' => 'SniVerifyMode',
        'source' => 'Source',
        'spreadCnt' => 'SpreadCnt',
        'tlsInspectRuleDescription' => 'TlsInspectRuleDescription',
        'tlsInspectRuleId' => 'TlsInspectRuleId',
        'tlsInspectRuleName' => 'TlsInspectRuleName',
        'tlsInspectRuleStatus' => 'TlsInspectRuleStatus',
    ];

    public function validate()
    {
        if (\is_array($this->associationFirewalls)) {
            Model::validateArray($this->associationFirewalls);
        }
        if (\is_array($this->domains)) {
            Model::validateArray($this->domains);
        }
        if (\is_array($this->source)) {
            Model::validateArray($this->source);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aliUid) {
            $res['AliUid'] = $this->aliUid;
        }

        if (null !== $this->associationFirewalls) {
            if (\is_array($this->associationFirewalls)) {
                $res['AssociationFirewalls'] = [];
                $n1 = 0;
                foreach ($this->associationFirewalls as $item1) {
                    $res['AssociationFirewalls'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->caCertId) {
            $res['CaCertId'] = $this->caCertId;
        }

        if (null !== $this->certVerifyMode) {
            $res['CertVerifyMode'] = $this->certVerifyMode;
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

        if (null !== $this->modifyTime) {
            $res['ModifyTime'] = $this->modifyTime;
        }

        if (null !== $this->product) {
            $res['Product'] = $this->product;
        }

        if (null !== $this->sniVerifyMode) {
            $res['SniVerifyMode'] = $this->sniVerifyMode;
        }

        if (null !== $this->source) {
            if (\is_array($this->source)) {
                $res['Source'] = [];
                $n1 = 0;
                foreach ($this->source as $item1) {
                    $res['Source'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->spreadCnt) {
            $res['SpreadCnt'] = $this->spreadCnt;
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
        if (isset($map['AliUid'])) {
            $model->aliUid = $map['AliUid'];
        }

        if (isset($map['AssociationFirewalls'])) {
            if (!empty($map['AssociationFirewalls'])) {
                $model->associationFirewalls = [];
                $n1 = 0;
                foreach ($map['AssociationFirewalls'] as $item1) {
                    $model->associationFirewalls[$n1] = associationFirewalls::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['CaCertId'])) {
            $model->caCertId = $map['CaCertId'];
        }

        if (isset($map['CertVerifyMode'])) {
            $model->certVerifyMode = $map['CertVerifyMode'];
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

        if (isset($map['ModifyTime'])) {
            $model->modifyTime = $map['ModifyTime'];
        }

        if (isset($map['Product'])) {
            $model->product = $map['Product'];
        }

        if (isset($map['SniVerifyMode'])) {
            $model->sniVerifyMode = $map['SniVerifyMode'];
        }

        if (isset($map['Source'])) {
            if (!empty($map['Source'])) {
                $model->source = [];
                $n1 = 0;
                foreach ($map['Source'] as $item1) {
                    $model->source[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SpreadCnt'])) {
            $model->spreadCnt = $map['SpreadCnt'];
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
