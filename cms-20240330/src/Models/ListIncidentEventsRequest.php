<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListIncidentEventsRequest extends Model
{
    /**
     * @var string
     */
    public $arrayIndex;

    /**
     * @var string
     */
    public $dimension;

    /**
     * @var int
     */
    public $endTime;

    /**
     * @var string
     */
    public $groupBy;

    /**
     * @var string
     */
    public $incidentUuid;

    /**
     * @var string
     */
    public $labels;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $resourceDomain;

    /**
     * @var string
     */
    public $resourceEntityId;

    /**
     * @var string
     */
    public $resourceEntityType;

    /**
     * @var string
     */
    public $resourceProps;

    /**
     * @var string
     */
    public $resourceTags;

    /**
     * @var string
     */
    public $severity;

    /**
     * @var int
     */
    public $startTime;

    /**
     * @var int
     */
    public $status;

    /**
     * @var string
     */
    public $textIndex;

    /**
     * @var string
     */
    public $title;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'arrayIndex' => 'arrayIndex',
        'dimension' => 'dimension',
        'endTime' => 'endTime',
        'groupBy' => 'groupBy',
        'incidentUuid' => 'incidentUuid',
        'labels' => 'labels',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'resourceDomain' => 'resourceDomain',
        'resourceEntityId' => 'resourceEntityId',
        'resourceEntityType' => 'resourceEntityType',
        'resourceProps' => 'resourceProps',
        'resourceTags' => 'resourceTags',
        'severity' => 'severity',
        'startTime' => 'startTime',
        'status' => 'status',
        'textIndex' => 'textIndex',
        'title' => 'title',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->arrayIndex) {
            $res['arrayIndex'] = $this->arrayIndex;
        }

        if (null !== $this->dimension) {
            $res['dimension'] = $this->dimension;
        }

        if (null !== $this->endTime) {
            $res['endTime'] = $this->endTime;
        }

        if (null !== $this->groupBy) {
            $res['groupBy'] = $this->groupBy;
        }

        if (null !== $this->incidentUuid) {
            $res['incidentUuid'] = $this->incidentUuid;
        }

        if (null !== $this->labels) {
            $res['labels'] = $this->labels;
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
        }

        if (null !== $this->resourceDomain) {
            $res['resourceDomain'] = $this->resourceDomain;
        }

        if (null !== $this->resourceEntityId) {
            $res['resourceEntityId'] = $this->resourceEntityId;
        }

        if (null !== $this->resourceEntityType) {
            $res['resourceEntityType'] = $this->resourceEntityType;
        }

        if (null !== $this->resourceProps) {
            $res['resourceProps'] = $this->resourceProps;
        }

        if (null !== $this->resourceTags) {
            $res['resourceTags'] = $this->resourceTags;
        }

        if (null !== $this->severity) {
            $res['severity'] = $this->severity;
        }

        if (null !== $this->startTime) {
            $res['startTime'] = $this->startTime;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->textIndex) {
            $res['textIndex'] = $this->textIndex;
        }

        if (null !== $this->title) {
            $res['title'] = $this->title;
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
        if (isset($map['arrayIndex'])) {
            $model->arrayIndex = $map['arrayIndex'];
        }

        if (isset($map['dimension'])) {
            $model->dimension = $map['dimension'];
        }

        if (isset($map['endTime'])) {
            $model->endTime = $map['endTime'];
        }

        if (isset($map['groupBy'])) {
            $model->groupBy = $map['groupBy'];
        }

        if (isset($map['incidentUuid'])) {
            $model->incidentUuid = $map['incidentUuid'];
        }

        if (isset($map['labels'])) {
            $model->labels = $map['labels'];
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        if (isset($map['resourceDomain'])) {
            $model->resourceDomain = $map['resourceDomain'];
        }

        if (isset($map['resourceEntityId'])) {
            $model->resourceEntityId = $map['resourceEntityId'];
        }

        if (isset($map['resourceEntityType'])) {
            $model->resourceEntityType = $map['resourceEntityType'];
        }

        if (isset($map['resourceProps'])) {
            $model->resourceProps = $map['resourceProps'];
        }

        if (isset($map['resourceTags'])) {
            $model->resourceTags = $map['resourceTags'];
        }

        if (isset($map['severity'])) {
            $model->severity = $map['severity'];
        }

        if (isset($map['startTime'])) {
            $model->startTime = $map['startTime'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['textIndex'])) {
            $model->textIndex = $map['textIndex'];
        }

        if (isset($map['title'])) {
            $model->title = $map['title'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
