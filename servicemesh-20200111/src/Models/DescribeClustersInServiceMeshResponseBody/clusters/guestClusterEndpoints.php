<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Servicemesh\V20200111\Models\DescribeClustersInServiceMeshResponseBody\clusters;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Servicemesh\V20200111\Models\DescribeClustersInServiceMeshResponseBody\clusters\guestClusterEndpoints\loadBalancers;

class guestClusterEndpoints extends Model
{
    /**
     * @var string
     */
    public $currentServer;

    /**
     * @var loadBalancers[]
     */
    public $loadBalancers;

    /**
     * @var bool
     */
    public $loadFailed;
    protected $_name = [
        'currentServer' => 'CurrentServer',
        'loadBalancers' => 'LoadBalancers',
        'loadFailed' => 'LoadFailed',
    ];

    public function validate()
    {
        if (\is_array($this->loadBalancers)) {
            Model::validateArray($this->loadBalancers);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->currentServer) {
            $res['CurrentServer'] = $this->currentServer;
        }

        if (null !== $this->loadBalancers) {
            if (\is_array($this->loadBalancers)) {
                $res['LoadBalancers'] = [];
                $n1 = 0;
                foreach ($this->loadBalancers as $item1) {
                    $res['LoadBalancers'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->loadFailed) {
            $res['LoadFailed'] = $this->loadFailed;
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
        if (isset($map['CurrentServer'])) {
            $model->currentServer = $map['CurrentServer'];
        }

        if (isset($map['LoadBalancers'])) {
            if (!empty($map['LoadBalancers'])) {
                $model->loadBalancers = [];
                $n1 = 0;
                foreach ($map['LoadBalancers'] as $item1) {
                    $model->loadBalancers[$n1] = loadBalancers::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['LoadFailed'])) {
            $model->loadFailed = $map['LoadFailed'];
        }

        return $model;
    }
}
