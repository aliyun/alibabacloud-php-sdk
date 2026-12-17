<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertMetricsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\AlertRuleAlertMetricFilterDef;
use AlibabaCloud\SDK\Cms\V20240330\Models\AlertRuleAlertMetricParamDef;
use AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertMetricsResponseBody\data\exprTemplate;

class data extends Model
{
    /**
     * @var string
     */
    public $alertLevel;

    /**
     * @var string
     */
    public $alertMessageCn;

    /**
     * @var string
     */
    public $alertMessageEn;

    /**
     * @var string
     */
    public $alertMetricId;

    /**
     * @var string
     */
    public $baseUnit;

    /**
     * @var string
     */
    public $displayNameCn;

    /**
     * @var string
     */
    public $displayNameEn;

    /**
     * @var string
     */
    public $displayStatementCn;

    /**
     * @var string
     */
    public $displayStatementEn;

    /**
     * @var int
     */
    public $duration;

    /**
     * @var exprTemplate
     */
    public $exprTemplate;

    /**
     * @var string[]
     */
    public $extInfo;

    /**
     * @var AlertRuleAlertMetricFilterDef[]
     */
    public $filters;

    /**
     * @var string
     */
    public $group;

    /**
     * @var AlertRuleAlertMetricParamDef[]
     */
    public $params;

    /**
     * @var string
     */
    public $unitCn;

    /**
     * @var string
     */
    public $unitEn;
    protected $_name = [
        'alertLevel' => 'alertLevel',
        'alertMessageCn' => 'alertMessageCn',
        'alertMessageEn' => 'alertMessageEn',
        'alertMetricId' => 'alertMetricId',
        'baseUnit' => 'baseUnit',
        'displayNameCn' => 'displayNameCn',
        'displayNameEn' => 'displayNameEn',
        'displayStatementCn' => 'displayStatementCn',
        'displayStatementEn' => 'displayStatementEn',
        'duration' => 'duration',
        'exprTemplate' => 'exprTemplate',
        'extInfo' => 'extInfo',
        'filters' => 'filters',
        'group' => 'group',
        'params' => 'params',
        'unitCn' => 'unitCn',
        'unitEn' => 'unitEn',
    ];

    public function validate()
    {
        if (null !== $this->exprTemplate) {
            $this->exprTemplate->validate();
        }
        if (\is_array($this->extInfo)) {
            Model::validateArray($this->extInfo);
        }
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
        if (null !== $this->alertLevel) {
            $res['alertLevel'] = $this->alertLevel;
        }

        if (null !== $this->alertMessageCn) {
            $res['alertMessageCn'] = $this->alertMessageCn;
        }

        if (null !== $this->alertMessageEn) {
            $res['alertMessageEn'] = $this->alertMessageEn;
        }

        if (null !== $this->alertMetricId) {
            $res['alertMetricId'] = $this->alertMetricId;
        }

        if (null !== $this->baseUnit) {
            $res['baseUnit'] = $this->baseUnit;
        }

        if (null !== $this->displayNameCn) {
            $res['displayNameCn'] = $this->displayNameCn;
        }

        if (null !== $this->displayNameEn) {
            $res['displayNameEn'] = $this->displayNameEn;
        }

        if (null !== $this->displayStatementCn) {
            $res['displayStatementCn'] = $this->displayStatementCn;
        }

        if (null !== $this->displayStatementEn) {
            $res['displayStatementEn'] = $this->displayStatementEn;
        }

        if (null !== $this->duration) {
            $res['duration'] = $this->duration;
        }

        if (null !== $this->exprTemplate) {
            $res['exprTemplate'] = null !== $this->exprTemplate ? $this->exprTemplate->toArray($noStream) : $this->exprTemplate;
        }

        if (null !== $this->extInfo) {
            if (\is_array($this->extInfo)) {
                $res['extInfo'] = [];
                foreach ($this->extInfo as $key1 => $value1) {
                    $res['extInfo'][$key1] = $value1;
                }
            }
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

        if (null !== $this->group) {
            $res['group'] = $this->group;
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

        if (null !== $this->unitCn) {
            $res['unitCn'] = $this->unitCn;
        }

        if (null !== $this->unitEn) {
            $res['unitEn'] = $this->unitEn;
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
        if (isset($map['alertLevel'])) {
            $model->alertLevel = $map['alertLevel'];
        }

        if (isset($map['alertMessageCn'])) {
            $model->alertMessageCn = $map['alertMessageCn'];
        }

        if (isset($map['alertMessageEn'])) {
            $model->alertMessageEn = $map['alertMessageEn'];
        }

        if (isset($map['alertMetricId'])) {
            $model->alertMetricId = $map['alertMetricId'];
        }

        if (isset($map['baseUnit'])) {
            $model->baseUnit = $map['baseUnit'];
        }

        if (isset($map['displayNameCn'])) {
            $model->displayNameCn = $map['displayNameCn'];
        }

        if (isset($map['displayNameEn'])) {
            $model->displayNameEn = $map['displayNameEn'];
        }

        if (isset($map['displayStatementCn'])) {
            $model->displayStatementCn = $map['displayStatementCn'];
        }

        if (isset($map['displayStatementEn'])) {
            $model->displayStatementEn = $map['displayStatementEn'];
        }

        if (isset($map['duration'])) {
            $model->duration = $map['duration'];
        }

        if (isset($map['exprTemplate'])) {
            $model->exprTemplate = exprTemplate::fromMap($map['exprTemplate']);
        }

        if (isset($map['extInfo'])) {
            if (!empty($map['extInfo'])) {
                $model->extInfo = [];
                foreach ($map['extInfo'] as $key1 => $value1) {
                    $model->extInfo[$key1] = $value1;
                }
            }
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

        if (isset($map['group'])) {
            $model->group = $map['group'];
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

        if (isset($map['unitCn'])) {
            $model->unitCn = $map['unitCn'];
        }

        if (isset($map['unitEn'])) {
            $model->unitEn = $map['unitEn'];
        }

        return $model;
    }
}
