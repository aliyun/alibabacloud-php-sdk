<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListAlertRulesRequest extends Model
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
     * @var AlertRuleLabelFilter
     */
    public $labelFilter;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var AlertRuleNotificationFilter
     */
    public $notificationFilter;

    /**
     * @var string
     */
    public $notifyStrategyId;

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
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $partitionKey;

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
        'alertRuleId' => 'alertRuleId',
        'bizSource' => 'bizSource',
        'datasourceType' => 'datasourceType',
        'displayNameKeyWord' => 'displayNameKeyWord',
        'enabled' => 'enabled',
        'labelFilter' => 'labelFilter',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'notificationFilter' => 'notificationFilter',
        'notifyStrategyId' => 'notifyStrategyId',
        'observeResourceGlobalScope' => 'observeResourceGlobalScope',
        'observeResourceInstanceId' => 'observeResourceInstanceId',
        'observeResourceType' => 'observeResourceType',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'partitionKey' => 'partitionKey',
        'severityLevels' => 'severityLevels',
        'status' => 'status',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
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

        if (null !== $this->datasourceType) {
            $res['datasourceType'] = $this->datasourceType;
        }

        if (null !== $this->displayNameKeyWord) {
            $res['displayNameKeyWord'] = $this->displayNameKeyWord;
        }

        if (null !== $this->enabled) {
            $res['enabled'] = $this->enabled;
        }

        if (null !== $this->labelFilter) {
            $res['labelFilter'] = null !== $this->labelFilter ? $this->labelFilter->toArray($noStream) : $this->labelFilter;
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
        }

        if (null !== $this->notificationFilter) {
            $res['notificationFilter'] = null !== $this->notificationFilter ? $this->notificationFilter->toArray($noStream) : $this->notificationFilter;
        }

        if (null !== $this->notifyStrategyId) {
            $res['notifyStrategyId'] = $this->notifyStrategyId;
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

        if (null !== $this->pageNumber) {
            $res['pageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['pageSize'] = $this->pageSize;
        }

        if (null !== $this->partitionKey) {
            $res['partitionKey'] = $this->partitionKey;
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
        if (isset($map['alertRuleId'])) {
            $model->alertRuleId = $map['alertRuleId'];
        }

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

        if (isset($map['labelFilter'])) {
            $model->labelFilter = AlertRuleLabelFilter::fromMap($map['labelFilter']);
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        if (isset($map['notificationFilter'])) {
            $model->notificationFilter = AlertRuleNotificationFilter::fromMap($map['notificationFilter']);
        }

        if (isset($map['notifyStrategyId'])) {
            $model->notifyStrategyId = $map['notifyStrategyId'];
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

        if (isset($map['pageNumber'])) {
            $model->pageNumber = $map['pageNumber'];
        }

        if (isset($map['pageSize'])) {
            $model->pageSize = $map['pageSize'];
        }

        if (isset($map['partitionKey'])) {
            $model->partitionKey = $map['partitionKey'];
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
