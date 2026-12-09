<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeCloneNamespaceResponseBody\cloneNamespaces\namespaceCloneContext;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeCloneNamespaceResponseBody\cloneNamespaces\namespaceCloneContext\stateCloneContext\deploymentsWithoutState;
use AlibabaCloud\SDK\Foasconsole\V20211028\Models\DescribeCloneNamespaceResponseBody\cloneNamespaces\namespaceCloneContext\stateCloneContext\deploymentsWithState;

class stateCloneContext extends Model
{
    /**
     * @var deploymentsWithState[]
     */
    public $deploymentsWithState;

    /**
     * @var deploymentsWithoutState[]
     */
    public $deploymentsWithoutState;
    protected $_name = [
        'deploymentsWithState' => 'DeploymentsWithState',
        'deploymentsWithoutState' => 'DeploymentsWithoutState',
    ];

    public function validate()
    {
        if (\is_array($this->deploymentsWithState)) {
            Model::validateArray($this->deploymentsWithState);
        }
        if (\is_array($this->deploymentsWithoutState)) {
            Model::validateArray($this->deploymentsWithoutState);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->deploymentsWithState) {
            if (\is_array($this->deploymentsWithState)) {
                $res['DeploymentsWithState'] = [];
                $n1 = 0;
                foreach ($this->deploymentsWithState as $item1) {
                    $res['DeploymentsWithState'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->deploymentsWithoutState) {
            if (\is_array($this->deploymentsWithoutState)) {
                $res['DeploymentsWithoutState'] = [];
                $n1 = 0;
                foreach ($this->deploymentsWithoutState as $item1) {
                    $res['DeploymentsWithoutState'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['DeploymentsWithState'])) {
            if (!empty($map['DeploymentsWithState'])) {
                $model->deploymentsWithState = [];
                $n1 = 0;
                foreach ($map['DeploymentsWithState'] as $item1) {
                    $model->deploymentsWithState[$n1] = deploymentsWithState::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['DeploymentsWithoutState'])) {
            if (!empty($map['DeploymentsWithoutState'])) {
                $model->deploymentsWithoutState = [];
                $n1 = 0;
                foreach ($map['DeploymentsWithoutState'] as $item1) {
                    $model->deploymentsWithoutState[$n1] = deploymentsWithoutState::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
