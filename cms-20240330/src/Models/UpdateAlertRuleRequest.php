<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class UpdateAlertRuleRequest extends Model
{
    /**
     * @var string[]
     */
    public $annotations;

    /**
     * @var AlertRuleCondition
     */
    public $condition;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var int
     */
    public $interval;

    /**
     * @var string[]
     */
    public $labels;

    /**
     * @var string
     */
    public $level;

    /**
     * @var string
     */
    public $message;

    /**
     * @var AlertRuleQuery
     */
    public $query;

    /**
     * @var AlertRuleSend
     */
    public $send;

    /**
     * @var string
     */
    public $partitionKey;
    protected $_name = [
        'annotations' => 'annotations',
        'condition' => 'condition',
        'displayName' => 'displayName',
        'interval' => 'interval',
        'labels' => 'labels',
        'level' => 'level',
        'message' => 'message',
        'query' => 'query',
        'send' => 'send',
        'partitionKey' => 'partitionKey',
    ];

    public function validate()
    {
        if (\is_array($this->annotations)) {
            Model::validateArray($this->annotations);
        }
        if (null !== $this->condition) {
            $this->condition->validate();
        }
        if (\is_array($this->labels)) {
            Model::validateArray($this->labels);
        }
        if (null !== $this->query) {
            $this->query->validate();
        }
        if (null !== $this->send) {
            $this->send->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->annotations) {
            if (\is_array($this->annotations)) {
                $res['annotations'] = [];
                foreach ($this->annotations as $key1 => $value1) {
                    $res['annotations'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->condition) {
            $res['condition'] = null !== $this->condition ? $this->condition->toArray($noStream) : $this->condition;
        }

        if (null !== $this->displayName) {
            $res['displayName'] = $this->displayName;
        }

        if (null !== $this->interval) {
            $res['interval'] = $this->interval;
        }

        if (null !== $this->labels) {
            if (\is_array($this->labels)) {
                $res['labels'] = [];
                foreach ($this->labels as $key1 => $value1) {
                    $res['labels'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->level) {
            $res['level'] = $this->level;
        }

        if (null !== $this->message) {
            $res['message'] = $this->message;
        }

        if (null !== $this->query) {
            $res['query'] = null !== $this->query ? $this->query->toArray($noStream) : $this->query;
        }

        if (null !== $this->send) {
            $res['send'] = null !== $this->send ? $this->send->toArray($noStream) : $this->send;
        }

        if (null !== $this->partitionKey) {
            $res['partitionKey'] = $this->partitionKey;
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
        if (isset($map['annotations'])) {
            if (!empty($map['annotations'])) {
                $model->annotations = [];
                foreach ($map['annotations'] as $key1 => $value1) {
                    $model->annotations[$key1] = $value1;
                }
            }
        }

        if (isset($map['condition'])) {
            $model->condition = AlertRuleCondition::fromMap($map['condition']);
        }

        if (isset($map['displayName'])) {
            $model->displayName = $map['displayName'];
        }

        if (isset($map['interval'])) {
            $model->interval = $map['interval'];
        }

        if (isset($map['labels'])) {
            if (!empty($map['labels'])) {
                $model->labels = [];
                foreach ($map['labels'] as $key1 => $value1) {
                    $model->labels[$key1] = $value1;
                }
            }
        }

        if (isset($map['level'])) {
            $model->level = $map['level'];
        }

        if (isset($map['message'])) {
            $model->message = $map['message'];
        }

        if (isset($map['query'])) {
            $model->query = AlertRuleQuery::fromMap($map['query']);
        }

        if (isset($map['send'])) {
            $model->send = AlertRuleSend::fromMap($map['send']);
        }

        if (isset($map['partitionKey'])) {
            $model->partitionKey = $map['partitionKey'];
        }

        return $model;
    }
}
