<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingRecommendationResponseBody\recommendedSteps;

use AlibabaCloud\Dara\Model;

class overPrivilegedRecommendedStep extends Model
{
    /**
     * @var string
     */
    public $policyArn;

    /**
     * @var string[]
     */
    public $policyAttachedScopes;

    /**
     * @var string
     */
    public $policyUpdateTime;

    /**
     * @var string
     */
    public $recommendedAction;

    /**
     * @var string
     */
    public $recommendedPolicyArn;

    /**
     * @var string[]
     */
    public $recommendedPolicyAttachedScopes;
    protected $_name = [
        'policyArn' => 'PolicyArn',
        'policyAttachedScopes' => 'PolicyAttachedScopes',
        'policyUpdateTime' => 'PolicyUpdateTime',
        'recommendedAction' => 'RecommendedAction',
        'recommendedPolicyArn' => 'RecommendedPolicyArn',
        'recommendedPolicyAttachedScopes' => 'RecommendedPolicyAttachedScopes',
    ];

    public function validate()
    {
        if (\is_array($this->policyAttachedScopes)) {
            Model::validateArray($this->policyAttachedScopes);
        }
        if (\is_array($this->recommendedPolicyAttachedScopes)) {
            Model::validateArray($this->recommendedPolicyAttachedScopes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->policyArn) {
            $res['PolicyArn'] = $this->policyArn;
        }

        if (null !== $this->policyAttachedScopes) {
            if (\is_array($this->policyAttachedScopes)) {
                $res['PolicyAttachedScopes'] = [];
                $n1 = 0;
                foreach ($this->policyAttachedScopes as $item1) {
                    $res['PolicyAttachedScopes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->policyUpdateTime) {
            $res['PolicyUpdateTime'] = $this->policyUpdateTime;
        }

        if (null !== $this->recommendedAction) {
            $res['RecommendedAction'] = $this->recommendedAction;
        }

        if (null !== $this->recommendedPolicyArn) {
            $res['RecommendedPolicyArn'] = $this->recommendedPolicyArn;
        }

        if (null !== $this->recommendedPolicyAttachedScopes) {
            if (\is_array($this->recommendedPolicyAttachedScopes)) {
                $res['RecommendedPolicyAttachedScopes'] = [];
                $n1 = 0;
                foreach ($this->recommendedPolicyAttachedScopes as $item1) {
                    $res['RecommendedPolicyAttachedScopes'][$n1] = $item1;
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
        if (isset($map['PolicyArn'])) {
            $model->policyArn = $map['PolicyArn'];
        }

        if (isset($map['PolicyAttachedScopes'])) {
            if (!empty($map['PolicyAttachedScopes'])) {
                $model->policyAttachedScopes = [];
                $n1 = 0;
                foreach ($map['PolicyAttachedScopes'] as $item1) {
                    $model->policyAttachedScopes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['PolicyUpdateTime'])) {
            $model->policyUpdateTime = $map['PolicyUpdateTime'];
        }

        if (isset($map['RecommendedAction'])) {
            $model->recommendedAction = $map['RecommendedAction'];
        }

        if (isset($map['RecommendedPolicyArn'])) {
            $model->recommendedPolicyArn = $map['RecommendedPolicyArn'];
        }

        if (isset($map['RecommendedPolicyAttachedScopes'])) {
            if (!empty($map['RecommendedPolicyAttachedScopes'])) {
                $model->recommendedPolicyAttachedScopes = [];
                $n1 = 0;
                foreach ($map['RecommendedPolicyAttachedScopes'] as $item1) {
                    $model->recommendedPolicyAttachedScopes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
