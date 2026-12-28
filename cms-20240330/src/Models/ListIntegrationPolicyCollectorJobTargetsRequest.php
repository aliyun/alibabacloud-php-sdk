<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListIntegrationPolicyCollectorJobTargetsRequest extends Model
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
     * @var string[]
     */
    public $labels;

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
        'labels' => 'labels',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'state' => 'state',
        'targetIp' => 'targetIp',
    ];

    public function validate()
    {
        if (\is_array($this->labels)) {
            Model::validateArray($this->labels);
        }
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

        if (null !== $this->labels) {
            if (\is_array($this->labels)) {
                $res['labels'] = [];
                foreach ($this->labels as $key1 => $value1) {
                    $res['labels'][$key1] = $value1;
                }
            }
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
            if (!empty($map['labels'])) {
                $model->labels = [];
                foreach ($map['labels'] as $key1 => $value1) {
                    $model->labels[$key1] = $value1;
                }
            }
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
