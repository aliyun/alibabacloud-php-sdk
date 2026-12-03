<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetConversationMessagesResponseBody\data\messages;

use AlibabaCloud\Dara\Model;

class commandSelection extends Model
{
    /**
     * @var string
     */
    public $analysisMode;

    /**
     * @var string
     */
    public $commandId;

    /**
     * @var string
     */
    public $domainId;

    /**
     * @var string
     */
    public $skillName;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $turnId;

    /**
     * @var string
     */
    public $workflowId;
    protected $_name = [
        'analysisMode' => 'analysisMode',
        'commandId' => 'commandId',
        'domainId' => 'domainId',
        'skillName' => 'skillName',
        'status' => 'status',
        'turnId' => 'turnId',
        'workflowId' => 'workflowId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analysisMode) {
            $res['analysisMode'] = $this->analysisMode;
        }

        if (null !== $this->commandId) {
            $res['commandId'] = $this->commandId;
        }

        if (null !== $this->domainId) {
            $res['domainId'] = $this->domainId;
        }

        if (null !== $this->skillName) {
            $res['skillName'] = $this->skillName;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->turnId) {
            $res['turnId'] = $this->turnId;
        }

        if (null !== $this->workflowId) {
            $res['workflowId'] = $this->workflowId;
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
        if (isset($map['analysisMode'])) {
            $model->analysisMode = $map['analysisMode'];
        }

        if (isset($map['commandId'])) {
            $model->commandId = $map['commandId'];
        }

        if (isset($map['domainId'])) {
            $model->domainId = $map['domainId'];
        }

        if (isset($map['skillName'])) {
            $model->skillName = $map['skillName'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['turnId'])) {
            $model->turnId = $map['turnId'];
        }

        if (isset($map['workflowId'])) {
            $model->workflowId = $map['workflowId'];
        }

        return $model;
    }
}
