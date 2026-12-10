<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListAlertEventIntegrationPoliciesResponseBody extends Model
{
    /**
     * @var AlertEventIntegrationPolicyForView[]
     */
    public $alertEventIntegrationPolicyList;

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
    public $requestId;
    protected $_name = [
        'alertEventIntegrationPolicyList' => 'alertEventIntegrationPolicyList',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'requestId' => 'requestId',
    ];

    public function validate()
    {
        if (\is_array($this->alertEventIntegrationPolicyList)) {
            Model::validateArray($this->alertEventIntegrationPolicyList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertEventIntegrationPolicyList) {
            if (\is_array($this->alertEventIntegrationPolicyList)) {
                $res['alertEventIntegrationPolicyList'] = [];
                $n1 = 0;
                foreach ($this->alertEventIntegrationPolicyList as $item1) {
                    $res['alertEventIntegrationPolicyList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->maxResults) {
            $res['maxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['nextToken'] = $this->nextToken;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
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
        if (isset($map['alertEventIntegrationPolicyList'])) {
            if (!empty($map['alertEventIntegrationPolicyList'])) {
                $model->alertEventIntegrationPolicyList = [];
                $n1 = 0;
                foreach ($map['alertEventIntegrationPolicyList'] as $item1) {
                    $model->alertEventIntegrationPolicyList[$n1] = AlertEventIntegrationPolicyForView::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['maxResults'])) {
            $model->maxResults = $map['maxResults'];
        }

        if (isset($map['nextToken'])) {
            $model->nextToken = $map['nextToken'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        return $model;
    }
}
