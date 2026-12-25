<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class ListEscalationPoliciesResponseBody extends Model
{
    /**
     * @var IncidentEscalationPolicyForView[]
     */
    public $escalationPolicyList;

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
        'escalationPolicyList' => 'escalationPolicyList',
        'maxResults' => 'maxResults',
        'nextToken' => 'nextToken',
        'requestId' => 'requestId',
    ];

    public function validate()
    {
        if (\is_array($this->escalationPolicyList)) {
            Model::validateArray($this->escalationPolicyList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->escalationPolicyList) {
            if (\is_array($this->escalationPolicyList)) {
                $res['escalationPolicyList'] = [];
                $n1 = 0;
                foreach ($this->escalationPolicyList as $item1) {
                    $res['escalationPolicyList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['escalationPolicyList'])) {
            if (!empty($map['escalationPolicyList'])) {
                $model->escalationPolicyList = [];
                $n1 = 0;
                foreach ($map['escalationPolicyList'] as $item1) {
                    $model->escalationPolicyList[$n1] = IncidentEscalationPolicyForView::fromMap($item1);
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
