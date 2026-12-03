<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class RespondAgentActionRequest extends Model
{
    /**
     * @var string
     */
    public $actionId;

    /**
     * @var string
     */
    public $actionKind;

    /**
     * @var string
     */
    public $agentType;

    /**
     * @var string
     */
    public $conversationId;

    /**
     * @var string
     */
    public $decision;

    /**
     * @var string
     */
    public $freeText;

    /**
     * @var string[]
     */
    public $optionIds;

    /**
     * @var string
     */
    public $responseText;
    protected $_name = [
        'actionId' => 'actionId',
        'actionKind' => 'actionKind',
        'agentType' => 'agentType',
        'conversationId' => 'conversationId',
        'decision' => 'decision',
        'freeText' => 'freeText',
        'optionIds' => 'optionIds',
        'responseText' => 'responseText',
    ];

    public function validate()
    {
        if (\is_array($this->optionIds)) {
            Model::validateArray($this->optionIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->actionId) {
            $res['actionId'] = $this->actionId;
        }

        if (null !== $this->actionKind) {
            $res['actionKind'] = $this->actionKind;
        }

        if (null !== $this->agentType) {
            $res['agentType'] = $this->agentType;
        }

        if (null !== $this->conversationId) {
            $res['conversationId'] = $this->conversationId;
        }

        if (null !== $this->decision) {
            $res['decision'] = $this->decision;
        }

        if (null !== $this->freeText) {
            $res['freeText'] = $this->freeText;
        }

        if (null !== $this->optionIds) {
            if (\is_array($this->optionIds)) {
                $res['optionIds'] = [];
                $n1 = 0;
                foreach ($this->optionIds as $item1) {
                    $res['optionIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->responseText) {
            $res['responseText'] = $this->responseText;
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

        if (isset($map['actionKind'])) {
            $model->actionKind = $map['actionKind'];
        }

        if (isset($map['agentType'])) {
            $model->agentType = $map['agentType'];
        }

        if (isset($map['conversationId'])) {
            $model->conversationId = $map['conversationId'];
        }

        if (isset($map['decision'])) {
            $model->decision = $map['decision'];
        }

        if (isset($map['freeText'])) {
            $model->freeText = $map['freeText'];
        }

        if (isset($map['optionIds'])) {
            if (!empty($map['optionIds'])) {
                $model->optionIds = [];
                $n1 = 0;
                foreach ($map['optionIds'] as $item1) {
                    $model->optionIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['responseText'])) {
            $model->responseText = $map['responseText'];
        }

        return $model;
    }
}
