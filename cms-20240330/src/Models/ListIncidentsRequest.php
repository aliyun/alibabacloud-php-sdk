<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListIncidentsRequest extends Model
{
    /**
     * @var string
     */
    public $arrayIndex;

    /**
     * @var int
     */
    public $endTime;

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
    public $operator;

    /**
     * @var string
     */
    public $owner;

    /**
     * @var string
     */
    public $participant;

    /**
     * @var string
     */
    public $planId;

    /**
     * @var string
     */
    public $relatedIncidentUuid;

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
    public $rootCauseCategory;

    /**
     * @var string
     */
    public $severity;

    /**
     * @var string
     */
    public $solution;

    /**
     * @var int
     */
    public $startTime;

    /**
     * @var string
     */
    public $state;

    /**
     * @var string
     */
    public $tags;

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
        'endTime' => 'endTime',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'operator' => 'operator',
        'owner' => 'owner',
        'participant' => 'participant',
        'planId' => 'planId',
        'relatedIncidentUuid' => 'relatedIncidentUuid',
        'resourceDomain' => 'resourceDomain',
        'resourceEntityId' => 'resourceEntityId',
        'resourceEntityType' => 'resourceEntityType',
        'resourceProps' => 'resourceProps',
        'resourceTags' => 'resourceTags',
        'rootCauseCategory' => 'rootCauseCategory',
        'severity' => 'severity',
        'solution' => 'solution',
        'startTime' => 'startTime',
        'state' => 'state',
        'tags' => 'tags',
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

        if (null !== $this->endTime) {
            $res['endTime'] = $this->endTime;
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
        }

        if (null !== $this->operator) {
            $res['operator'] = $this->operator;
        }

        if (null !== $this->owner) {
            $res['owner'] = $this->owner;
        }

        if (null !== $this->participant) {
            $res['participant'] = $this->participant;
        }

        if (null !== $this->planId) {
            $res['planId'] = $this->planId;
        }

        if (null !== $this->relatedIncidentUuid) {
            $res['relatedIncidentUuid'] = $this->relatedIncidentUuid;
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

        if (null !== $this->rootCauseCategory) {
            $res['rootCauseCategory'] = $this->rootCauseCategory;
        }

        if (null !== $this->severity) {
            $res['severity'] = $this->severity;
        }

        if (null !== $this->solution) {
            $res['solution'] = $this->solution;
        }

        if (null !== $this->startTime) {
            $res['startTime'] = $this->startTime;
        }

        if (null !== $this->state) {
            $res['state'] = $this->state;
        }

        if (null !== $this->tags) {
            $res['tags'] = $this->tags;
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

        if (isset($map['endTime'])) {
            $model->endTime = $map['endTime'];
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        if (isset($map['operator'])) {
            $model->operator = $map['operator'];
        }

        if (isset($map['owner'])) {
            $model->owner = $map['owner'];
        }

        if (isset($map['participant'])) {
            $model->participant = $map['participant'];
        }

        if (isset($map['planId'])) {
            $model->planId = $map['planId'];
        }

        if (isset($map['relatedIncidentUuid'])) {
            $model->relatedIncidentUuid = $map['relatedIncidentUuid'];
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

        if (isset($map['rootCauseCategory'])) {
            $model->rootCauseCategory = $map['rootCauseCategory'];
        }

        if (isset($map['severity'])) {
            $model->severity = $map['severity'];
        }

        if (isset($map['solution'])) {
            $model->solution = $map['solution'];
        }

        if (isset($map['startTime'])) {
            $model->startTime = $map['startTime'];
        }

        if (isset($map['state'])) {
            $model->state = $map['state'];
        }

        if (isset($map['tags'])) {
            $model->tags = $map['tags'];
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
