<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class DisableAlertRulesRequest extends Model
{
    /**
     * @var string[]
     */
    public $alertRuleIds;

    /**
     * @var string
     */
    public $partitionKey;
    protected $_name = [
        'alertRuleIds' => 'alertRuleIds',
        'partitionKey' => 'partitionKey',
    ];

    public function validate()
    {
        if (\is_array($this->alertRuleIds)) {
            Model::validateArray($this->alertRuleIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertRuleIds) {
            if (\is_array($this->alertRuleIds)) {
                $res['alertRuleIds'] = [];
                $n1 = 0;
                foreach ($this->alertRuleIds as $item1) {
                    $res['alertRuleIds'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['alertRuleIds'])) {
            if (!empty($map['alertRuleIds'])) {
                $model->alertRuleIds = [];
                $n1 = 0;
                foreach ($map['alertRuleIds'] as $item1) {
                    $model->alertRuleIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['partitionKey'])) {
            $model->partitionKey = $map['partitionKey'];
        }

        return $model;
    }
}
