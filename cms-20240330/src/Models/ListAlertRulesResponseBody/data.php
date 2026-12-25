<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\ListAlertRulesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Cms\V20240330\Models\AlertRuleCondition;
use AlibabaCloud\SDK\Cms\V20240330\Models\AlertRuleDataSource;
use AlibabaCloud\SDK\Cms\V20240330\Models\AlertRuleQuery;
use AlibabaCloud\SDK\Cms\V20240330\Models\AlertRuleSend;

class data extends Model
{
    /**
     * @var string
     */
    public $alertRuleId;

    /**
     * @var string[]
     */
    public $annotations;

    /**
     * @var string
     */
    public $bizSource;

    /**
     * @var AlertRuleCondition
     */
    public $condition;

    /**
     * @var string
     */
    public $createdBy;

    /**
     * @var AlertRuleDataSource
     */
    public $datasource;

    /**
     * @var string
     */
    public $datasourceType;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var int
     */
    public $gmtCreate;

    /**
     * @var int
     */
    public $gmtModified;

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
     * @var bool
     */
    public $observeResourceGlobalScope;

    /**
     * @var string
     */
    public $observeResourceList;

    /**
     * @var string
     */
    public $observeResourceType;

    /**
     * @var AlertRuleQuery
     */
    public $query;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var AlertRuleSend
     */
    public $send;

    /**
     * @var int
     */
    public $severityFlags;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'alertRuleId' => 'alertRuleId',
        'annotations' => 'annotations',
        'bizSource' => 'bizSource',
        'condition' => 'condition',
        'createdBy' => 'createdBy',
        'datasource' => 'datasource',
        'datasourceType' => 'datasourceType',
        'displayName' => 'displayName',
        'enabled' => 'enabled',
        'gmtCreate' => 'gmtCreate',
        'gmtModified' => 'gmtModified',
        'interval' => 'interval',
        'labels' => 'labels',
        'level' => 'level',
        'message' => 'message',
        'observeResourceGlobalScope' => 'observeResourceGlobalScope',
        'observeResourceList' => 'observeResourceList',
        'observeResourceType' => 'observeResourceType',
        'query' => 'query',
        'regionId' => 'regionId',
        'send' => 'send',
        'severityFlags' => 'severityFlags',
        'status' => 'status',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        if (\is_array($this->annotations)) {
            Model::validateArray($this->annotations);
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
        if (null !== $this->send) {
            $this->send->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertRuleId) {
            $res['alertRuleId'] = $this->alertRuleId;
        }

        if (null !== $this->annotations) {
            if (\is_array($this->annotations)) {
                $res['annotations'] = [];
                foreach ($this->annotations as $key1 => $value1) {
                    $res['annotations'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->bizSource) {
            $res['bizSource'] = $this->bizSource;
        }

        if (null !== $this->condition) {
            $res['condition'] = null !== $this->condition ? $this->condition->toArray($noStream) : $this->condition;
        }

        if (null !== $this->createdBy) {
            $res['createdBy'] = $this->createdBy;
        }

        if (null !== $this->datasource) {
            $res['datasource'] = null !== $this->datasource ? $this->datasource->toArray($noStream) : $this->datasource;
        }

        if (null !== $this->datasourceType) {
            $res['datasourceType'] = $this->datasourceType;
        }

        if (null !== $this->displayName) {
            $res['displayName'] = $this->displayName;
        }

        if (null !== $this->enabled) {
            $res['enabled'] = $this->enabled;
        }

        if (null !== $this->gmtCreate) {
            $res['gmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['gmtModified'] = $this->gmtModified;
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

        if (null !== $this->observeResourceGlobalScope) {
            $res['observeResourceGlobalScope'] = $this->observeResourceGlobalScope;
        }

        if (null !== $this->observeResourceList) {
            $res['observeResourceList'] = $this->observeResourceList;
        }

        if (null !== $this->observeResourceType) {
            $res['observeResourceType'] = $this->observeResourceType;
        }

        if (null !== $this->query) {
            $res['query'] = null !== $this->query ? $this->query->toArray($noStream) : $this->query;
        }

        if (null !== $this->regionId) {
            $res['regionId'] = $this->regionId;
        }

        if (null !== $this->send) {
            $res['send'] = null !== $this->send ? $this->send->toArray($noStream) : $this->send;
        }

        if (null !== $this->severityFlags) {
            $res['severityFlags'] = $this->severityFlags;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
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
        if (isset($map['alertRuleId'])) {
            $model->alertRuleId = $map['alertRuleId'];
        }

        if (isset($map['annotations'])) {
            if (!empty($map['annotations'])) {
                $model->annotations = [];
                foreach ($map['annotations'] as $key1 => $value1) {
                    $model->annotations[$key1] = $value1;
                }
            }
        }

        if (isset($map['bizSource'])) {
            $model->bizSource = $map['bizSource'];
        }

        if (isset($map['condition'])) {
            $model->condition = AlertRuleCondition::fromMap($map['condition']);
        }

        if (isset($map['createdBy'])) {
            $model->createdBy = $map['createdBy'];
        }

        if (isset($map['datasource'])) {
            $model->datasource = AlertRuleDataSource::fromMap($map['datasource']);
        }

        if (isset($map['datasourceType'])) {
            $model->datasourceType = $map['datasourceType'];
        }

        if (isset($map['displayName'])) {
            $model->displayName = $map['displayName'];
        }

        if (isset($map['enabled'])) {
            $model->enabled = $map['enabled'];
        }

        if (isset($map['gmtCreate'])) {
            $model->gmtCreate = $map['gmtCreate'];
        }

        if (isset($map['gmtModified'])) {
            $model->gmtModified = $map['gmtModified'];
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

        if (isset($map['observeResourceGlobalScope'])) {
            $model->observeResourceGlobalScope = $map['observeResourceGlobalScope'];
        }

        if (isset($map['observeResourceList'])) {
            $model->observeResourceList = $map['observeResourceList'];
        }

        if (isset($map['observeResourceType'])) {
            $model->observeResourceType = $map['observeResourceType'];
        }

        if (isset($map['query'])) {
            $model->query = AlertRuleQuery::fromMap($map['query']);
        }

        if (isset($map['regionId'])) {
            $model->regionId = $map['regionId'];
        }

        if (isset($map['send'])) {
            $model->send = AlertRuleSend::fromMap($map['send']);
        }

        if (isset($map['severityFlags'])) {
            $model->severityFlags = $map['severityFlags'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
