<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListAlertEventIntegrationPoliciesRequest extends Model
{
    /**
     * @var string
     */
    public $alertEventIntegrationPolicyId;

    /**
     * @var string
     */
    public $alertEventIntegrationPolicyName;

    /**
     * @var string
     */
    public $direction;

    /**
     * @var bool
     */
    public $enable;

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
    public $orderBy;

    /**
     * @var string
     */
    public $workspace;
    protected $_name = [
        'alertEventIntegrationPolicyId' => 'alertEventIntegrationPolicyId',
        'alertEventIntegrationPolicyName' => 'alertEventIntegrationPolicyName',
        'direction' => 'direction',
        'enable' => 'enable',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'orderBy' => 'orderBy',
        'workspace' => 'workspace',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertEventIntegrationPolicyId) {
            $res['alertEventIntegrationPolicyId'] = $this->alertEventIntegrationPolicyId;
        }

        if (null !== $this->alertEventIntegrationPolicyName) {
            $res['alertEventIntegrationPolicyName'] = $this->alertEventIntegrationPolicyName;
        }

        if (null !== $this->direction) {
            $res['direction'] = $this->direction;
        }

        if (null !== $this->enable) {
            $res['enable'] = $this->enable;
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
        }

        if (null !== $this->orderBy) {
            $res['orderBy'] = $this->orderBy;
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
        if (isset($map['alertEventIntegrationPolicyId'])) {
            $model->alertEventIntegrationPolicyId = $map['alertEventIntegrationPolicyId'];
        }

        if (isset($map['alertEventIntegrationPolicyName'])) {
            $model->alertEventIntegrationPolicyName = $map['alertEventIntegrationPolicyName'];
        }

        if (isset($map['direction'])) {
            $model->direction = $map['direction'];
        }

        if (isset($map['enable'])) {
            $model->enable = $map['enable'];
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        if (isset($map['orderBy'])) {
            $model->orderBy = $map['orderBy'];
        }

        if (isset($map['workspace'])) {
            $model->workspace = $map['workspace'];
        }

        return $model;
    }
}
