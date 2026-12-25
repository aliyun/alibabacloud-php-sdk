<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\SyncAlertRulesByGroupRequest\rules;

class SyncAlertRulesByGroupRequest extends Model
{
    /**
     * @var string
     */
    public $bizSource;

    /**
     * @var AlertRuleDataSource
     */
    public $datasource;

    /**
     * @var string
     */
    public $group;

    /**
     * @var rules[]
     */
    public $rules;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'bizSource' => 'bizSource',
        'datasource' => 'datasource',
        'group' => 'group',
        'rules' => 'rules',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        if (null !== $this->datasource) {
            $this->datasource->validate();
        }
        if (\is_array($this->rules)) {
            Model::validateArray($this->rules);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizSource) {
            $res['bizSource'] = $this->bizSource;
        }

        if (null !== $this->datasource) {
            $res['datasource'] = null !== $this->datasource ? $this->datasource->toArray($noStream) : $this->datasource;
        }

        if (null !== $this->group) {
            $res['group'] = $this->group;
        }

        if (null !== $this->rules) {
            if (\is_array($this->rules)) {
                $res['rules'] = [];
                $n1 = 0;
                foreach ($this->rules as $item1) {
                    $res['rules'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->workspace) {
            $res['workspace'] = $this->workspace;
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
        if (isset($map['bizSource'])) {
            $model->bizSource = $map['bizSource'];
        }

        if (isset($map['datasource'])) {
            $model->datasource = AlertRuleDataSource::fromMap($map['datasource']);
        }

        if (isset($map['group'])) {
            $model->group = $map['group'];
        }

        if (isset($map['rules'])) {
            if (!empty($map['rules'])) {
                $model->rules = [];
                $n1 = 0;
                foreach ($map['rules'] as $item1) {
                    $model->rules[$n1] = rules::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
