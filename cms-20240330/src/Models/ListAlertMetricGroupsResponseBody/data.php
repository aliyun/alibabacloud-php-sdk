<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertMetricGroupsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\AlertRuleAlertMetricFilterDef;
use AlibabaCloud\SDK\Cms\V20240330\Models\AlertRuleAlertMetricParamDef;

class data extends Model
{
    /**
     * @var string
     */
    public $alertMetricGroupId;

    /**
     * @var string
     */
    public $datasourceTypes;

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
     * @var AlertRuleAlertMetricFilterDef[]
     */
    public $filters;

    /**
     * @var int
     */
    public $orderIndex;

    /**
     * @var AlertRuleAlertMetricParamDef[]
     */
    public $params;
    protected $_name = [
        'alertMetricGroupId' => 'alertMetricGroupId',
        'datasourceTypes' => 'datasourceTypes',
        'descriptionCn' => 'descriptionCn',
        'descriptionEn' => 'descriptionEn',
        'displayNameCn' => 'displayNameCn',
        'displayNameEn' => 'displayNameEn',
        'filters' => 'filters',
        'orderIndex' => 'orderIndex',
        'params' => 'params',
    ];

    public function validate()
    {
        if (\is_array($this->filters)) {
            Model::validateArray($this->filters);
        }
        if (\is_array($this->params)) {
            Model::validateArray($this->params);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertMetricGroupId) {
            $res['alertMetricGroupId'] = $this->alertMetricGroupId;
        }

        if (null !== $this->datasourceTypes) {
            $res['datasourceTypes'] = $this->datasourceTypes;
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

        if (null !== $this->filters) {
            if (\is_array($this->filters)) {
                $res['filters'] = [];
                $n1 = 0;
                foreach ($this->filters as $item1) {
                    $res['filters'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->orderIndex) {
            $res['orderIndex'] = $this->orderIndex;
        }

        if (null !== $this->params) {
            if (\is_array($this->params)) {
                $res['params'] = [];
                $n1 = 0;
                foreach ($this->params as $item1) {
                    $res['params'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['alertMetricGroupId'])) {
            $model->alertMetricGroupId = $map['alertMetricGroupId'];
        }

        if (isset($map['datasourceTypes'])) {
            $model->datasourceTypes = $map['datasourceTypes'];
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

        if (isset($map['filters'])) {
            if (!empty($map['filters'])) {
                $model->filters = [];
                $n1 = 0;
                foreach ($map['filters'] as $item1) {
                    $model->filters[$n1] = AlertRuleAlertMetricFilterDef::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['orderIndex'])) {
            $model->orderIndex = $map['orderIndex'];
        }

        if (isset($map['params'])) {
            if (!empty($map['params'])) {
                $model->params = [];
                $n1 = 0;
                foreach ($map['params'] as $item1) {
                    $model->params[$n1] = AlertRuleAlertMetricParamDef::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
