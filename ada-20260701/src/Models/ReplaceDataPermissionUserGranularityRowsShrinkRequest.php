<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models;

use AlibabaCloud\Dara\Model;

class ReplaceDataPermissionUserGranularityRowsShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $customerUserId;

    /**
     * @var string
     */
    public $granularityId;

    /**
     * @var string
     */
    public $integrationId;

    /**
     * @var string
     */
    public $rowsShrink;
    protected $_name = [
        'customerUserId' => 'CustomerUserId',
        'granularityId' => 'GranularityId',
        'integrationId' => 'IntegrationId',
        'rowsShrink' => 'Rows',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->customerUserId) {
            $res['CustomerUserId'] = $this->customerUserId;
        }

        if (null !== $this->granularityId) {
            $res['GranularityId'] = $this->granularityId;
        }

        if (null !== $this->integrationId) {
            $res['IntegrationId'] = $this->integrationId;
        }

        if (null !== $this->rowsShrink) {
            $res['Rows'] = $this->rowsShrink;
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
        if (isset($map['CustomerUserId'])) {
            $model->customerUserId = $map['CustomerUserId'];
        }

        if (isset($map['GranularityId'])) {
            $model->granularityId = $map['GranularityId'];
        }

        if (isset($map['IntegrationId'])) {
            $model->integrationId = $map['IntegrationId'];
        }

        if (isset($map['Rows'])) {
            $model->rowsShrink = $map['Rows'];
        }

        return $model;
    }
}
