<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceConfigResponseBody\attackSurfaceConfig;

use AlibabaCloud\Dara\Model;

class resourceDirectoryPurchaseInfo extends Model
{
    /**
     * @var int
     */
    public $billingUid;
    protected $_name = [
        'billingUid' => 'BillingUid',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->billingUid) {
            $res['BillingUid'] = $this->billingUid;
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
        if (isset($map['BillingUid'])) {
            $model->billingUid = $map['BillingUid'];
        }

        return $model;
    }
}
