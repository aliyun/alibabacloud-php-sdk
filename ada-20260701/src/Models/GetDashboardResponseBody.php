<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetDashboardResponseBody\dashboard;
use AlibabaCloud\SDK\Ada\V20260701\Models\GetDashboardResponseBody\queries;

class GetDashboardResponseBody extends Model
{
    /**
     * @var string
     */
    public $changeOrigin;

    /**
     * @var string
     */
    public $commitMessage;

    /**
     * @var string
     */
    public $content;

    /**
     * @var dashboard
     */
    public $dashboard;

    /**
     * @var int
     */
    public $dataUpdateTime;

    /**
     * @var string
     */
    public $filterValues;

    /**
     * @var string
     */
    public $filters;

    /**
     * @var int
     */
    public $gmtCreate;

    /**
     * @var bool
     */
    public $hasUnpublishedChanges;

    /**
     * @var string
     */
    public $insightSlots;

    /**
     * @var string
     */
    public $permission;

    /**
     * @var string
     */
    public $publishedVersion;

    /**
     * @var queries[]
     */
    public $queries;

    /**
     * @var int
     */
    public $refreshIntervalSeconds;

    /**
     * @var string
     */
    public $refreshPolicy;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $restoredFromVersion;

    /**
     * @var string
     */
    public $source;

    /**
     * @var string
     */
    public $timeZone;

    /**
     * @var string
     */
    public $version;

    /**
     * @var string
     */
    public $viewMode;
    protected $_name = [
        'changeOrigin' => 'ChangeOrigin',
        'commitMessage' => 'CommitMessage',
        'content' => 'Content',
        'dashboard' => 'Dashboard',
        'dataUpdateTime' => 'DataUpdateTime',
        'filterValues' => 'FilterValues',
        'filters' => 'Filters',
        'gmtCreate' => 'GmtCreate',
        'hasUnpublishedChanges' => 'HasUnpublishedChanges',
        'insightSlots' => 'InsightSlots',
        'permission' => 'Permission',
        'publishedVersion' => 'PublishedVersion',
        'queries' => 'Queries',
        'refreshIntervalSeconds' => 'RefreshIntervalSeconds',
        'refreshPolicy' => 'RefreshPolicy',
        'requestId' => 'RequestId',
        'restoredFromVersion' => 'RestoredFromVersion',
        'source' => 'Source',
        'timeZone' => 'TimeZone',
        'version' => 'Version',
        'viewMode' => 'ViewMode',
    ];

    public function validate()
    {
        if (null !== $this->dashboard) {
            $this->dashboard->validate();
        }
        if (\is_array($this->queries)) {
            Model::validateArray($this->queries);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->changeOrigin) {
            $res['ChangeOrigin'] = $this->changeOrigin;
        }

        if (null !== $this->commitMessage) {
            $res['CommitMessage'] = $this->commitMessage;
        }

        if (null !== $this->content) {
            $res['Content'] = $this->content;
        }

        if (null !== $this->dashboard) {
            $res['Dashboard'] = null !== $this->dashboard ? $this->dashboard->toArray($noStream) : $this->dashboard;
        }

        if (null !== $this->dataUpdateTime) {
            $res['DataUpdateTime'] = $this->dataUpdateTime;
        }

        if (null !== $this->filterValues) {
            $res['FilterValues'] = $this->filterValues;
        }

        if (null !== $this->filters) {
            $res['Filters'] = $this->filters;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->hasUnpublishedChanges) {
            $res['HasUnpublishedChanges'] = $this->hasUnpublishedChanges;
        }

        if (null !== $this->insightSlots) {
            $res['InsightSlots'] = $this->insightSlots;
        }

        if (null !== $this->permission) {
            $res['Permission'] = $this->permission;
        }

        if (null !== $this->publishedVersion) {
            $res['PublishedVersion'] = $this->publishedVersion;
        }

        if (null !== $this->queries) {
            if (\is_array($this->queries)) {
                $res['Queries'] = [];
                $n1 = 0;
                foreach ($this->queries as $item1) {
                    $res['Queries'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->refreshIntervalSeconds) {
            $res['RefreshIntervalSeconds'] = $this->refreshIntervalSeconds;
        }

        if (null !== $this->refreshPolicy) {
            $res['RefreshPolicy'] = $this->refreshPolicy;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->restoredFromVersion) {
            $res['RestoredFromVersion'] = $this->restoredFromVersion;
        }

        if (null !== $this->source) {
            $res['Source'] = $this->source;
        }

        if (null !== $this->timeZone) {
            $res['TimeZone'] = $this->timeZone;
        }

        if (null !== $this->version) {
            $res['Version'] = $this->version;
        }

        if (null !== $this->viewMode) {
            $res['ViewMode'] = $this->viewMode;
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
        if (isset($map['ChangeOrigin'])) {
            $model->changeOrigin = $map['ChangeOrigin'];
        }

        if (isset($map['CommitMessage'])) {
            $model->commitMessage = $map['CommitMessage'];
        }

        if (isset($map['Content'])) {
            $model->content = $map['Content'];
        }

        if (isset($map['Dashboard'])) {
            $model->dashboard = dashboard::fromMap($map['Dashboard']);
        }

        if (isset($map['DataUpdateTime'])) {
            $model->dataUpdateTime = $map['DataUpdateTime'];
        }

        if (isset($map['FilterValues'])) {
            $model->filterValues = $map['FilterValues'];
        }

        if (isset($map['Filters'])) {
            $model->filters = $map['Filters'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['HasUnpublishedChanges'])) {
            $model->hasUnpublishedChanges = $map['HasUnpublishedChanges'];
        }

        if (isset($map['InsightSlots'])) {
            $model->insightSlots = $map['InsightSlots'];
        }

        if (isset($map['Permission'])) {
            $model->permission = $map['Permission'];
        }

        if (isset($map['PublishedVersion'])) {
            $model->publishedVersion = $map['PublishedVersion'];
        }

        if (isset($map['Queries'])) {
            if (!empty($map['Queries'])) {
                $model->queries = [];
                $n1 = 0;
                foreach ($map['Queries'] as $item1) {
                    $model->queries[$n1] = queries::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RefreshIntervalSeconds'])) {
            $model->refreshIntervalSeconds = $map['RefreshIntervalSeconds'];
        }

        if (isset($map['RefreshPolicy'])) {
            $model->refreshPolicy = $map['RefreshPolicy'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['RestoredFromVersion'])) {
            $model->restoredFromVersion = $map['RestoredFromVersion'];
        }

        if (isset($map['Source'])) {
            $model->source = $map['Source'];
        }

        if (isset($map['TimeZone'])) {
            $model->timeZone = $map['TimeZone'];
        }

        if (isset($map['Version'])) {
            $model->version = $map['Version'];
        }

        if (isset($map['ViewMode'])) {
            $model->viewMode = $map['ViewMode'];
        }

        return $model;
    }
}
