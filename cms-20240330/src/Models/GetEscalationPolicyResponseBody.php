<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class GetEscalationPolicyResponseBody extends Model
{
    /**
     * @var IncidentEscalationPolicyForView
     */
    public $escalationPolicy;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'escalationPolicy' => 'escalationPolicy',
        'requestId' => 'requestId',
    ];

    public function validate()
    {
        if (null !== $this->escalationPolicy) {
            $this->escalationPolicy->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->escalationPolicy) {
            $res['escalationPolicy'] = null !== $this->escalationPolicy ? $this->escalationPolicy->toArray($noStream) : $this->escalationPolicy;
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
        if (isset($map['escalationPolicy'])) {
            $model->escalationPolicy = IncidentEscalationPolicyForView::fromMap($map['escalationPolicy']);
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        return $model;
    }
}
