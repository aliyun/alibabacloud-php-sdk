<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models;

use AlibabaCloud\Dara\Model;

class AuditRuleConfig extends Model
{
    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $name;

    /**
     * @var int
     */
    public $revision;

    /**
     * @var string
     */
    public $ruleGroup;

    /**
     * @var mixed[]
     */
    public $ruleJson;

    /**
     * @var string
     */
    public $ruleKind;
    protected $_name = [
        'enabled' => 'enabled',
        'id' => 'id',
        'name' => 'name',
        'revision' => 'revision',
        'ruleGroup' => 'ruleGroup',
        'ruleJson' => 'ruleJson',
        'ruleKind' => 'ruleKind',
    ];

    public function validate()
    {
        if (\is_array($this->ruleJson)) {
            Model::validateArray($this->ruleJson);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->enabled) {
            $res['enabled'] = $this->enabled;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->name) {
            $res['name'] = $this->name;
        }

        if (null !== $this->revision) {
            $res['revision'] = $this->revision;
        }

        if (null !== $this->ruleGroup) {
            $res['ruleGroup'] = $this->ruleGroup;
        }

        if (null !== $this->ruleJson) {
            if (\is_array($this->ruleJson)) {
                $res['ruleJson'] = [];
                foreach ($this->ruleJson as $key1 => $value1) {
                    $res['ruleJson'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->ruleKind) {
            $res['ruleKind'] = $this->ruleKind;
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
        if (isset($map['enabled'])) {
            $model->enabled = $map['enabled'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['name'])) {
            $model->name = $map['name'];
        }

        if (isset($map['revision'])) {
            $model->revision = $map['revision'];
        }

        if (isset($map['ruleGroup'])) {
            $model->ruleGroup = $map['ruleGroup'];
        }

        if (isset($map['ruleJson'])) {
            if (!empty($map['ruleJson'])) {
                $model->ruleJson = [];
                foreach ($map['ruleJson'] as $key1 => $value1) {
                    $model->ruleJson[$key1] = $value1;
                }
            }
        }

        if (isset($map['ruleKind'])) {
            $model->ruleKind = $map['ruleKind'];
        }

        return $model;
    }
}
