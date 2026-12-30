<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EPG\V20260715\Models\ListEgressProxyRuleGroupsResponseBody\egressProxyRuleGroups\forwardPolicy;

use AlibabaCloud\Dara\Model;

class upstreamProxies extends Model
{
    /**
     * @var string
     */
    public $egressProxyUpstreamId;
    protected $_name = [
        'egressProxyUpstreamId' => 'EgressProxyUpstreamId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->egressProxyUpstreamId) {
            $res['EgressProxyUpstreamId'] = $this->egressProxyUpstreamId;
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
        if (isset($map['EgressProxyUpstreamId'])) {
            $model->egressProxyUpstreamId = $map['EgressProxyUpstreamId'];
        }

        return $model;
    }
}
