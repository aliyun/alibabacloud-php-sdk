<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ververica\V20220718\Models;

use AlibabaCloud\Dara\Model;

class RbacPolicy extends Model
{
    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $policyId;

    /**
     * @var string
     */
    public $policyName;

    /**
     * @var string
     */
    public $state;

    /**
     * @var string[]
     */
    public $subPolicies;
    protected $_name = [
        'description' => 'description',
        'policyId' => 'policyId',
        'policyName' => 'policyName',
        'state' => 'state',
        'subPolicies' => 'subPolicies',
    ];

    public function validate()
    {
        if (\is_array($this->subPolicies)) {
            Model::validateArray($this->subPolicies);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->policyId) {
            $res['policyId'] = $this->policyId;
        }

        if (null !== $this->policyName) {
            $res['policyName'] = $this->policyName;
        }

        if (null !== $this->state) {
            $res['state'] = $this->state;
        }

        if (null !== $this->subPolicies) {
            if (\is_array($this->subPolicies)) {
                $res['subPolicies'] = [];
                $n1 = 0;
                foreach ($this->subPolicies as $item1) {
                    $res['subPolicies'][$n1] = $item1;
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
        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['policyId'])) {
            $model->policyId = $map['policyId'];
        }

        if (isset($map['policyName'])) {
            $model->policyName = $map['policyName'];
        }

        if (isset($map['state'])) {
            $model->state = $map['state'];
        }

        if (isset($map['subPolicies'])) {
            if (!empty($map['subPolicies'])) {
                $model->subPolicies = [];
                $n1 = 0;
                foreach ($map['subPolicies'] as $item1) {
                    $model->subPolicies[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
