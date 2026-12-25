<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class CountAlertRulesByFieldsRequest extends Model
{
    /**
     * @var string
     */
    public $bizSource;

    /**
     * @var string
     */
    public $datasourceType;

    /**
     * @var string
     */
    public $displayNameKeyWord;

    /**
     * @var bool
     */
    public $enabled;

    /**
     * @var string[]
     */
    public $fieldList;

    /**
     * @var AlertRuleLabelFilter
     */
    public $labelFilter;

    /**
     * @var AlertRuleNotificationFilter
     */
    public $notificationFilter;

    /**
     * @var bool
     */
    public $observeResourceGlobalScope;

    /**
     * @var string
     */
    public $observeResourceInstanceId;

    /**
     * @var string
     */
    public $observeResourceType;

    /**
     * @var string
     */
    public $severityLevels;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'bizSource' => 'bizSource',
        'datasourceType' => 'datasourceType',
        'displayNameKeyWord' => 'displayNameKeyWord',
        'enabled' => 'enabled',
        'fieldList' => 'fieldList',
        'labelFilter' => 'labelFilter',
        'notificationFilter' => 'notificationFilter',
        'observeResourceGlobalScope' => 'observeResourceGlobalScope',
        'observeResourceInstanceId' => 'observeResourceInstanceId',
        'observeResourceType' => 'observeResourceType',
        'severityLevels' => 'severityLevels',
        'status' => 'status',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        if (\is_array($this->fieldList)) {
            Model::validateArray($this->fieldList);
        }
        if (null !== $this->labelFilter) {
            $this->labelFilter->validate();
        }
        if (null !== $this->notificationFilter) {
            $this->notificationFilter->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizSource) {
            $res['bizSource'] = $this->bizSource;
        }

        if (null !== $this->datasourceType) {
            $res['datasourceType'] = $this->datasourceType;
        }

        if (null !== $this->displayNameKeyWord) {
            $res['displayNameKeyWord'] = $this->displayNameKeyWord;
        }

        if (null !== $this->enabled) {
            $res['enabled'] = $this->enabled;
        }

        if (null !== $this->fieldList) {
            if (\is_array($this->fieldList)) {
                $res['fieldList'] = [];
                $n1 = 0;
                foreach ($this->fieldList as $item1) {
                    $res['fieldList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->labelFilter) {
            $res['labelFilter'] = null !== $this->labelFilter ? $this->labelFilter->toArray($noStream) : $this->labelFilter;
        }

        if (null !== $this->notificationFilter) {
            $res['notificationFilter'] = null !== $this->notificationFilter ? $this->notificationFilter->toArray($noStream) : $this->notificationFilter;
        }

        if (null !== $this->observeResourceGlobalScope) {
            $res['observeResourceGlobalScope'] = $this->observeResourceGlobalScope;
        }

        if (null !== $this->observeResourceInstanceId) {
            $res['observeResourceInstanceId'] = $this->observeResourceInstanceId;
        }

        if (null !== $this->observeResourceType) {
            $res['observeResourceType'] = $this->observeResourceType;
        }

        if (null !== $this->severityLevels) {
            $res['severityLevels'] = $this->severityLevels;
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
        if (isset($map['bizSource'])) {
            $model->bizSource = $map['bizSource'];
        }

        if (isset($map['datasourceType'])) {
            $model->datasourceType = $map['datasourceType'];
        }

        if (isset($map['displayNameKeyWord'])) {
            $model->displayNameKeyWord = $map['displayNameKeyWord'];
        }

        if (isset($map['enabled'])) {
            $model->enabled = $map['enabled'];
        }

        if (isset($map['fieldList'])) {
            if (!empty($map['fieldList'])) {
                $model->fieldList = [];
                $n1 = 0;
                foreach ($map['fieldList'] as $item1) {
                    $model->fieldList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['labelFilter'])) {
            $model->labelFilter = AlertRuleLabelFilter::fromMap($map['labelFilter']);
        }

        if (isset($map['notificationFilter'])) {
            $model->notificationFilter = AlertRuleNotificationFilter::fromMap($map['notificationFilter']);
        }

        if (isset($map['observeResourceGlobalScope'])) {
            $model->observeResourceGlobalScope = $map['observeResourceGlobalScope'];
        }

        if (isset($map['observeResourceInstanceId'])) {
            $model->observeResourceInstanceId = $map['observeResourceInstanceId'];
        }

        if (isset($map['observeResourceType'])) {
            $model->observeResourceType = $map['observeResourceType'];
        }

        if (isset($map['severityLevels'])) {
            $model->severityLevels = $map['severityLevels'];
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
