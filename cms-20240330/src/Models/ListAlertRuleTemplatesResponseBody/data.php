<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertRuleTemplatesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\AlertRuleCondition;
use AlibabaCloud\SDK\Cms\V20240330\Models\AlertRuleDataSource;
use AlibabaCloud\SDK\Cms\V20240330\Models\AlertRuleQuery;

class data extends Model
{
    /**
     * @var string
     */
    public $alertRuleTemplateId;

    /**
     * @var string[]
     */
    public $annotationsCn;

    /**
     * @var string[]
     */
    public $annotationsEn;

    /**
     * @var string
     */
    public $bizSource;

    /**
     * @var AlertRuleCondition
     */
    public $condition;

    /**
     * @var AlertRuleDataSource
     */
    public $datasource;

    /**
     * @var string
     */
    public $descriptionCn;

    /**
     * @var string
     */
    public $descriptionEn;

    /**
     * @var string
     */
    public $displayNameCn;

    /**
     * @var string
     */
    public $displayNameEn;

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
    public $messageCn;

    /**
     * @var string
     */
    public $messageEn;

    /**
     * @var AlertRuleQuery
     */
    public $query;
    protected $_name = [
        'alertRuleTemplateId' => 'alertRuleTemplateId',
        'annotationsCn' => 'annotationsCn',
        'annotationsEn' => 'annotationsEn',
        'bizSource' => 'bizSource',
        'condition' => 'condition',
        'datasource' => 'datasource',
        'descriptionCn' => 'descriptionCn',
        'descriptionEn' => 'descriptionEn',
        'displayNameCn' => 'displayNameCn',
        'displayNameEn' => 'displayNameEn',
        'interval' => 'interval',
        'labels' => 'labels',
        'level' => 'level',
        'messageCn' => 'messageCn',
        'messageEn' => 'messageEn',
        'query' => 'query',
    ];

    public function validate()
    {
        if (\is_array($this->annotationsCn)) {
            Model::validateArray($this->annotationsCn);
        }
        if (\is_array($this->annotationsEn)) {
            Model::validateArray($this->annotationsEn);
        }
        if (null !== $this->condition) {
            $this->condition->validate();
        }
        if (null !== $this->datasource) {
            $this->datasource->validate();
        }
        if (\is_array($this->labels)) {
            Model::validateArray($this->labels);
        }
        if (null !== $this->query) {
            $this->query->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertRuleTemplateId) {
            $res['alertRuleTemplateId'] = $this->alertRuleTemplateId;
        }

        if (null !== $this->annotationsCn) {
            if (\is_array($this->annotationsCn)) {
                $res['annotationsCn'] = [];
                foreach ($this->annotationsCn as $key1 => $value1) {
                    $res['annotationsCn'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->annotationsEn) {
            if (\is_array($this->annotationsEn)) {
                $res['annotationsEn'] = [];
                foreach ($this->annotationsEn as $key1 => $value1) {
                    $res['annotationsEn'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->bizSource) {
            $res['bizSource'] = $this->bizSource;
        }

        if (null !== $this->condition) {
            $res['condition'] = null !== $this->condition ? $this->condition->toArray($noStream) : $this->condition;
        }

        if (null !== $this->datasource) {
            $res['datasource'] = null !== $this->datasource ? $this->datasource->toArray($noStream) : $this->datasource;
        }

        if (null !== $this->descriptionCn) {
            $res['descriptionCn'] = $this->descriptionCn;
        }

        if (null !== $this->descriptionEn) {
            $res['descriptionEn'] = $this->descriptionEn;
        }

        if (null !== $this->displayNameCn) {
            $res['displayNameCn'] = $this->displayNameCn;
        }

        if (null !== $this->displayNameEn) {
            $res['displayNameEn'] = $this->displayNameEn;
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

        if (null !== $this->messageCn) {
            $res['messageCn'] = $this->messageCn;
        }

        if (null !== $this->messageEn) {
            $res['messageEn'] = $this->messageEn;
        }

        if (null !== $this->query) {
            $res['query'] = null !== $this->query ? $this->query->toArray($noStream) : $this->query;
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
        if (isset($map['alertRuleTemplateId'])) {
            $model->alertRuleTemplateId = $map['alertRuleTemplateId'];
        }

        if (isset($map['annotationsCn'])) {
            if (!empty($map['annotationsCn'])) {
                $model->annotationsCn = [];
                foreach ($map['annotationsCn'] as $key1 => $value1) {
                    $model->annotationsCn[$key1] = $value1;
                }
            }
        }

        if (isset($map['annotationsEn'])) {
            if (!empty($map['annotationsEn'])) {
                $model->annotationsEn = [];
                foreach ($map['annotationsEn'] as $key1 => $value1) {
                    $model->annotationsEn[$key1] = $value1;
                }
            }
        }

        if (isset($map['bizSource'])) {
            $model->bizSource = $map['bizSource'];
        }

        if (isset($map['condition'])) {
            $model->condition = AlertRuleCondition::fromMap($map['condition']);
        }

        if (isset($map['datasource'])) {
            $model->datasource = AlertRuleDataSource::fromMap($map['datasource']);
        }

        if (isset($map['descriptionCn'])) {
            $model->descriptionCn = $map['descriptionCn'];
        }

        if (isset($map['descriptionEn'])) {
            $model->descriptionEn = $map['descriptionEn'];
        }

        if (isset($map['displayNameCn'])) {
            $model->displayNameCn = $map['displayNameCn'];
        }

        if (isset($map['displayNameEn'])) {
            $model->displayNameEn = $map['displayNameEn'];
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

        if (isset($map['messageCn'])) {
            $model->messageCn = $map['messageCn'];
        }

        if (isset($map['messageEn'])) {
            $model->messageEn = $map['messageEn'];
        }

        if (isset($map['query'])) {
            $model->query = AlertRuleQuery::fromMap($map['query']);
        }

        return $model;
    }
}
