<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WinNexo\V20260512\Models\GetSessionScanTaskResponseBody\scope;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WinNexo\V20260512\Models\GetSessionScanTaskResponseBody\scope\personal\feedbackUsers;

class personal extends Model
{
    /**
     * @var string[]
     */
    public $conversationTypes;

    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var feedbackUsers[]
     */
    public $feedbackUsers;

    /**
     * @var string[]
     */
    public $initiators;
    protected $_name = [
        'conversationTypes' => 'conversationTypes',
        'enabled' => 'enabled',
        'feedbackUsers' => 'feedbackUsers',
        'initiators' => 'initiators',
    ];

    public function validate()
    {
        if (\is_array($this->conversationTypes)) {
            Model::validateArray($this->conversationTypes);
        }
        if (\is_array($this->feedbackUsers)) {
            Model::validateArray($this->feedbackUsers);
        }
        if (\is_array($this->initiators)) {
            Model::validateArray($this->initiators);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->conversationTypes) {
            if (\is_array($this->conversationTypes)) {
                $res['conversationTypes'] = [];
                $n1 = 0;
                foreach ($this->conversationTypes as $item1) {
                    $res['conversationTypes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->enabled) {
            $res['enabled'] = $this->enabled;
        }

        if (null !== $this->feedbackUsers) {
            if (\is_array($this->feedbackUsers)) {
                $res['feedbackUsers'] = [];
                $n1 = 0;
                foreach ($this->feedbackUsers as $item1) {
                    $res['feedbackUsers'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->initiators) {
            if (\is_array($this->initiators)) {
                $res['initiators'] = [];
                $n1 = 0;
                foreach ($this->initiators as $item1) {
                    $res['initiators'][$n1] = $item1;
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
        if (isset($map['conversationTypes'])) {
            if (!empty($map['conversationTypes'])) {
                $model->conversationTypes = [];
                $n1 = 0;
                foreach ($map['conversationTypes'] as $item1) {
                    $model->conversationTypes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['enabled'])) {
            $model->enabled = $map['enabled'];
        }

        if (isset($map['feedbackUsers'])) {
            if (!empty($map['feedbackUsers'])) {
                $model->feedbackUsers = [];
                $n1 = 0;
                foreach ($map['feedbackUsers'] as $item1) {
                    $model->feedbackUsers[$n1] = feedbackUsers::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['initiators'])) {
            if (!empty($map['initiators'])) {
                $model->initiators = [];
                $n1 = 0;
                foreach ($map['initiators'] as $item1) {
                    $model->initiators[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
