<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\EPG\V20260715\Models\UpdateEgressProxyRuleGroupAttributeRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\EPG\V20260715\Models\UpdateEgressProxyRuleGroupAttributeRequest\forwardPolicy\addUpstreamProxies;
use AlibabaCloud\SDK\EPG\V20260715\Models\UpdateEgressProxyRuleGroupAttributeRequest\forwardPolicy\removeUpstreamProxies;

class forwardPolicy extends Model
{
    /**
     * @var addUpstreamProxies[]
     */
    public $addUpstreamProxies;

    /**
     * @var string
     */
    public $mode;

    /**
     * @var removeUpstreamProxies[]
     */
    public $removeUpstreamProxies;
    protected $_name = [
        'addUpstreamProxies' => 'AddUpstreamProxies',
        'mode' => 'Mode',
        'removeUpstreamProxies' => 'RemoveUpstreamProxies',
    ];

    public function validate()
    {
        if (\is_array($this->addUpstreamProxies)) {
            Model::validateArray($this->addUpstreamProxies);
        }
        if (\is_array($this->removeUpstreamProxies)) {
            Model::validateArray($this->removeUpstreamProxies);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->addUpstreamProxies) {
            if (\is_array($this->addUpstreamProxies)) {
                $res['AddUpstreamProxies'] = [];
                $n1 = 0;
                foreach ($this->addUpstreamProxies as $item1) {
                    $res['AddUpstreamProxies'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->mode) {
            $res['Mode'] = $this->mode;
        }

        if (null !== $this->removeUpstreamProxies) {
            if (\is_array($this->removeUpstreamProxies)) {
                $res['RemoveUpstreamProxies'] = [];
                $n1 = 0;
                foreach ($this->removeUpstreamProxies as $item1) {
                    $res['RemoveUpstreamProxies'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['AddUpstreamProxies'])) {
            if (!empty($map['AddUpstreamProxies'])) {
                $model->addUpstreamProxies = [];
                $n1 = 0;
                foreach ($map['AddUpstreamProxies'] as $item1) {
                    $model->addUpstreamProxies[$n1] = addUpstreamProxies::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Mode'])) {
            $model->mode = $map['Mode'];
        }

        if (isset($map['RemoveUpstreamProxies'])) {
            if (!empty($map['RemoveUpstreamProxies'])) {
                $model->removeUpstreamProxies = [];
                $n1 = 0;
                foreach ($map['RemoveUpstreamProxies'] as $item1) {
                    $model->removeUpstreamProxies[$n1] = removeUpstreamProxies::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
