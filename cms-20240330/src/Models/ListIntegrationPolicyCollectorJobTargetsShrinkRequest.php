<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListIntegrationPolicyCollectorJobTargetsShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $bindResourceId;

    /**
     * @var string
     */
    public $collectorName;

    /**
     * @var string
     */
    public $collectorReleaseName;

    /**
     * @var string
     */
    public $integrationPolicyId;

    /**
     * @var string
     */
    public $jobName;

    /**
     * @var string
     */
    public $jobNameFilter;

    /**
     * @var string
     */
    public $labelsShrink;

    /**
     * @var string
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $state;

    /**
     * @var string
     */
    public $targetIp;
    protected $_name = [
        'bindResourceId' => 'bindResourceId',
        'collectorName' => 'collectorName',
        'collectorReleaseName' => 'collectorReleaseName',
        'integrationPolicyId' => 'integrationPolicyId',
        'jobName' => 'jobName',
        'jobNameFilter' => 'jobNameFilter',
        'labelsShrink' => 'labels',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'state' => 'state',
        'targetIp' => 'targetIp',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bindResourceId) {
            $res['bindResourceId'] = $this->bindResourceId;
        }

        if (null !== $this->collectorName) {
            $res['collectorName'] = $this->collectorName;
        }

        if (null !== $this->collectorReleaseName) {
            $res['collectorReleaseName'] = $this->collectorReleaseName;
        }

        if (null !== $this->integrationPolicyId) {
            $res['integrationPolicyId'] = $this->integrationPolicyId;
        }

        if (null !== $this->jobName) {
            $res['jobName'] = $this->jobName;
        }

        if (null !== $this->jobNameFilter) {
            $res['jobNameFilter'] = $this->jobNameFilter;
        }

        if (null !== $this->labelsShrink) {
            $res['labels'] = $this->labelsShrink;
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
        }

        if (null !== $this->state) {
            $res['state'] = $this->state;
        }

        if (null !== $this->targetIp) {
            $res['targetIp'] = $this->targetIp;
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
        if (isset($map['bindResourceId'])) {
            $model->bindResourceId = $map['bindResourceId'];
        }

        if (isset($map['collectorName'])) {
            $model->collectorName = $map['collectorName'];
        }

        if (isset($map['collectorReleaseName'])) {
            $model->collectorReleaseName = $map['collectorReleaseName'];
        }

        if (isset($map['integrationPolicyId'])) {
            $model->integrationPolicyId = $map['integrationPolicyId'];
        }

        if (isset($map['jobName'])) {
            $model->jobName = $map['jobName'];
        }

        if (isset($map['jobNameFilter'])) {
            $model->jobNameFilter = $map['jobNameFilter'];
        }

        if (isset($map['labels'])) {
            $model->labelsShrink = $map['labels'];
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        if (isset($map['state'])) {
            $model->state = $map['state'];
        }

        if (isset($map['targetIp'])) {
            $model->targetIp = $map['targetIp'];
        }

        return $model;
    }
}
