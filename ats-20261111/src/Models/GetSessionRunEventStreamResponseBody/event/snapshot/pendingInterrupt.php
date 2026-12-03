<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\snapshot;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\snapshot\pendingInterrupt\authorizationScope;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\snapshot\pendingInterrupt\businessTaskRef;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\snapshot\pendingInterrupt\executionStrategy;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionRunEventStreamResponseBody\event\snapshot\pendingInterrupt\targetTaskRef;

class pendingInterrupt extends Model
{
    /**
     * @var mixed[]
     */
    public $answerSchema;

    /**
     * @var authorizationScope
     */
    public $authorizationScope;

    /**
     * @var businessTaskRef
     */
    public $businessTaskRef;

    /**
     * @var string
     */
    public $decisionKind;

    /**
     * @var string
     */
    public $description;

    /**
     * @var executionStrategy
     */
    public $executionStrategy;

    /**
     * @var string
     */
    public $expiresAt;

    /**
     * @var string
     */
    public $interruptId;

    /**
     * @var int
     */
    public $planRevision;

    /**
     * @var string
     */
    public $scopeDigest;

    /**
     * @var int
     */
    public $scopeRevision;

    /**
     * @var targetTaskRef
     */
    public $targetTaskRef;
    protected $_name = [
        'answerSchema' => 'AnswerSchema',
        'authorizationScope' => 'AuthorizationScope',
        'businessTaskRef' => 'BusinessTaskRef',
        'decisionKind' => 'DecisionKind',
        'description' => 'Description',
        'executionStrategy' => 'ExecutionStrategy',
        'expiresAt' => 'ExpiresAt',
        'interruptId' => 'InterruptId',
        'planRevision' => 'PlanRevision',
        'scopeDigest' => 'ScopeDigest',
        'scopeRevision' => 'ScopeRevision',
        'targetTaskRef' => 'TargetTaskRef',
    ];

    public function validate()
    {
        if (\is_array($this->answerSchema)) {
            Model::validateArray($this->answerSchema);
        }
        if (null !== $this->authorizationScope) {
            $this->authorizationScope->validate();
        }
        if (null !== $this->businessTaskRef) {
            $this->businessTaskRef->validate();
        }
        if (null !== $this->executionStrategy) {
            $this->executionStrategy->validate();
        }
        if (null !== $this->targetTaskRef) {
            $this->targetTaskRef->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->answerSchema) {
            if (\is_array($this->answerSchema)) {
                $res['AnswerSchema'] = [];
                foreach ($this->answerSchema as $key1 => $value1) {
                    $res['AnswerSchema'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->authorizationScope) {
            $res['AuthorizationScope'] = null !== $this->authorizationScope ? $this->authorizationScope->toArray($noStream) : $this->authorizationScope;
        }

        if (null !== $this->businessTaskRef) {
            $res['BusinessTaskRef'] = null !== $this->businessTaskRef ? $this->businessTaskRef->toArray($noStream) : $this->businessTaskRef;
        }

        if (null !== $this->decisionKind) {
            $res['DecisionKind'] = $this->decisionKind;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->executionStrategy) {
            $res['ExecutionStrategy'] = null !== $this->executionStrategy ? $this->executionStrategy->toArray($noStream) : $this->executionStrategy;
        }

        if (null !== $this->expiresAt) {
            $res['ExpiresAt'] = $this->expiresAt;
        }

        if (null !== $this->interruptId) {
            $res['InterruptId'] = $this->interruptId;
        }

        if (null !== $this->planRevision) {
            $res['PlanRevision'] = $this->planRevision;
        }

        if (null !== $this->scopeDigest) {
            $res['ScopeDigest'] = $this->scopeDigest;
        }

        if (null !== $this->scopeRevision) {
            $res['ScopeRevision'] = $this->scopeRevision;
        }

        if (null !== $this->targetTaskRef) {
            $res['TargetTaskRef'] = null !== $this->targetTaskRef ? $this->targetTaskRef->toArray($noStream) : $this->targetTaskRef;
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
        if (isset($map['AnswerSchema'])) {
            if (!empty($map['AnswerSchema'])) {
                $model->answerSchema = [];
                foreach ($map['AnswerSchema'] as $key1 => $value1) {
                    $model->answerSchema[$key1] = $value1;
                }
            }
        }

        if (isset($map['AuthorizationScope'])) {
            $model->authorizationScope = authorizationScope::fromMap($map['AuthorizationScope']);
        }

        if (isset($map['BusinessTaskRef'])) {
            $model->businessTaskRef = businessTaskRef::fromMap($map['BusinessTaskRef']);
        }

        if (isset($map['DecisionKind'])) {
            $model->decisionKind = $map['DecisionKind'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['ExecutionStrategy'])) {
            $model->executionStrategy = executionStrategy::fromMap($map['ExecutionStrategy']);
        }

        if (isset($map['ExpiresAt'])) {
            $model->expiresAt = $map['ExpiresAt'];
        }

        if (isset($map['InterruptId'])) {
            $model->interruptId = $map['InterruptId'];
        }

        if (isset($map['PlanRevision'])) {
            $model->planRevision = $map['PlanRevision'];
        }

        if (isset($map['ScopeDigest'])) {
            $model->scopeDigest = $map['ScopeDigest'];
        }

        if (isset($map['ScopeRevision'])) {
            $model->scopeRevision = $map['ScopeRevision'];
        }

        if (isset($map['TargetTaskRef'])) {
            $model->targetTaskRef = targetTaskRef::fromMap($map['TargetTaskRef']);
        }

        return $model;
    }
}
