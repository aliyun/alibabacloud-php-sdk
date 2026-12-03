<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\RespondAgentActionResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\RespondAgentActionResponseBody\data\response;

class data extends Model
{
    /**
     * @var string
     */
    public $actionId;

    /**
     * @var string
     */
    public $approvalKind;

    /**
     * @var string
     */
    public $conversationId;

    /**
     * @var string
     */
    public $decision;

    /**
     * @var response
     */
    public $response;

    /**
     * @var string
     */
    public $runId;

    /**
     * @var bool
     */
    public $success;
    protected $_name = [
        'actionId' => 'actionId',
        'approvalKind' => 'approvalKind',
        'conversationId' => 'conversationId',
        'decision' => 'decision',
        'response' => 'response',
        'runId' => 'runId',
        'success' => 'success',
    ];

    public function validate()
    {
        if (null !== $this->response) {
            $this->response->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->actionId) {
            $res['actionId'] = $this->actionId;
        }

        if (null !== $this->approvalKind) {
            $res['approvalKind'] = $this->approvalKind;
        }

        if (null !== $this->conversationId) {
            $res['conversationId'] = $this->conversationId;
        }

        if (null !== $this->decision) {
            $res['decision'] = $this->decision;
        }

        if (null !== $this->response) {
            $res['response'] = null !== $this->response ? $this->response->toArray($noStream) : $this->response;
        }

        if (null !== $this->runId) {
            $res['runId'] = $this->runId;
        }

        if (null !== $this->success) {
            $res['success'] = $this->success;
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
        if (isset($map['actionId'])) {
            $model->actionId = $map['actionId'];
        }

        if (isset($map['approvalKind'])) {
            $model->approvalKind = $map['approvalKind'];
        }

        if (isset($map['conversationId'])) {
            $model->conversationId = $map['conversationId'];
        }

        if (isset($map['decision'])) {
            $model->decision = $map['decision'];
        }

        if (isset($map['response'])) {
            $model->response = response::fromMap($map['response']);
        }

        if (isset($map['runId'])) {
            $model->runId = $map['runId'];
        }

        if (isset($map['success'])) {
            $model->success = $map['success'];
        }

        return $model;
    }
}
