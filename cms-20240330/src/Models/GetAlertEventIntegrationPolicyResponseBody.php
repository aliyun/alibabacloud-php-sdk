<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class GetAlertEventIntegrationPolicyResponseBody extends Model
{
    /**
     * @var AlertEventIntegrationPolicyForView
     */
    public $alertEventIntegrationPolicy;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'alertEventIntegrationPolicy' => 'alertEventIntegrationPolicy',
        'requestId' => 'requestId',
    ];

    public function validate()
    {
        if (null !== $this->alertEventIntegrationPolicy) {
            $this->alertEventIntegrationPolicy->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertEventIntegrationPolicy) {
            $res['alertEventIntegrationPolicy'] = null !== $this->alertEventIntegrationPolicy ? $this->alertEventIntegrationPolicy->toArray($noStream) : $this->alertEventIntegrationPolicy;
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
        if (isset($map['alertEventIntegrationPolicy'])) {
            $model->alertEventIntegrationPolicy = AlertEventIntegrationPolicyForView::fromMap($map['alertEventIntegrationPolicy']);
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        return $model;
    }
}
