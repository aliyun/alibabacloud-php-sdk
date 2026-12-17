<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class CountAlertHistoriesByFieldsRequest extends Model
{
    /**
     * @var string
     */
    public $alertRuleId;

    /**
     * @var string
     */
    public $bizSource;

    /**
     * @var string
     */
    public $displayNameKeyWord;

    /**
     * @var string[]
     */
    public $fieldList;

    /**
     * @var string
     */
    public $instanceKey;

    /**
     * @var AlertRuleLabelFilter
     */
    public $labelFilter;

    /**
     * @var string
     */
    public $latestLevel;

    /**
     * @var string
     */
    public $maxLevel;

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
     * @var int
     */
    public $startTimeFrom;

    /**
     * @var int
     */
    public $startTimeTo;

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
        'bizSource' => 'bizSource',
        'displayNameKeyWord' => 'displayNameKeyWord',
        'fieldList' => 'fieldList',
        'instanceKey' => 'instanceKey',
        'labelFilter' => 'labelFilter',
        'latestLevel' => 'latestLevel',
        'maxLevel' => 'maxLevel',
        'notificationFilter' => 'notificationFilter',
        'observeResourceGlobalScope' => 'observeResourceGlobalScope',
        'observeResourceInstanceId' => 'observeResourceInstanceId',
        'observeResourceType' => 'observeResourceType',
        'startTimeFrom' => 'startTimeFrom',
        'startTimeTo' => 'startTimeTo',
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
        if (null !== $this->alertRuleId) {
            $res['alertRuleId'] = $this->alertRuleId;
        }

        if (null !== $this->bizSource) {
            $res['bizSource'] = $this->bizSource;
        }

        if (null !== $this->displayNameKeyWord) {
            $res['displayNameKeyWord'] = $this->displayNameKeyWord;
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

        if (null !== $this->instanceKey) {
            $res['instanceKey'] = $this->instanceKey;
        }

        if (null !== $this->labelFilter) {
            $res['labelFilter'] = null !== $this->labelFilter ? $this->labelFilter->toArray($noStream) : $this->labelFilter;
        }

        if (null !== $this->latestLevel) {
            $res['latestLevel'] = $this->latestLevel;
        }

        if (null !== $this->maxLevel) {
            $res['maxLevel'] = $this->maxLevel;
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

        if (null !== $this->startTimeFrom) {
            $res['startTimeFrom'] = $this->startTimeFrom;
        }

        if (null !== $this->startTimeTo) {
            $res['startTimeTo'] = $this->startTimeTo;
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

        if (isset($map['bizSource'])) {
            $model->bizSource = $map['bizSource'];
        }

        if (isset($map['displayNameKeyWord'])) {
            $model->displayNameKeyWord = $map['displayNameKeyWord'];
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

        if (isset($map['instanceKey'])) {
            $model->instanceKey = $map['instanceKey'];
        }

        if (isset($map['labelFilter'])) {
            $model->labelFilter = AlertRuleLabelFilter::fromMap($map['labelFilter']);
        }

        if (isset($map['latestLevel'])) {
            $model->latestLevel = $map['latestLevel'];
        }

        if (isset($map['maxLevel'])) {
            $model->maxLevel = $map['maxLevel'];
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

        if (isset($map['startTimeFrom'])) {
            $model->startTimeFrom = $map['startTimeFrom'];
        }

        if (isset($map['startTimeTo'])) {
            $model->startTimeTo = $map['startTimeTo'];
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
