<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EPG\V20260715\Models\ListEgressProxyRuleGroupsResponseBody\egressProxyRuleGroups;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\EPG\V20260715\Models\ListEgressProxyRuleGroupsResponseBody\egressProxyRuleGroups\forwardPolicy\upstreamProxies;

class forwardPolicy extends Model
{
    /**
     * @var string
     */
    public $mode;

    /**
     * @var upstreamProxies[]
     */
    public $upstreamProxies;
    protected $_name = [
        'mode' => 'Mode',
        'upstreamProxies' => 'UpstreamProxies',
    ];

    public function validate()
    {
        if (\is_array($this->upstreamProxies)) {
            Model::validateArray($this->upstreamProxies);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->mode) {
            $res['Mode'] = $this->mode;
        }

        if (null !== $this->upstreamProxies) {
            if (\is_array($this->upstreamProxies)) {
                $res['UpstreamProxies'] = [];
                $n1 = 0;
                foreach ($this->upstreamProxies as $item1) {
                    $res['UpstreamProxies'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['Mode'])) {
            $model->mode = $map['Mode'];
        }

        if (isset($map['UpstreamProxies'])) {
            if (!empty($map['UpstreamProxies'])) {
                $model->upstreamProxies = [];
                $n1 = 0;
                foreach ($map['UpstreamProxies'] as $item1) {
                    $model->upstreamProxies[$n1] = upstreamProxies::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
