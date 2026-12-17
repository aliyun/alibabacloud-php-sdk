<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models;

use AlibabaCloud\Dara\Model;

class GetCustomerBasicDetailRequest extends Model
{
    /**
     * @var int
     */
    public $businessRelationType;

    /**
     * @var int
     */
    public $customerPk;
    protected $_name = [
        'businessRelationType' => 'BusinessRelationType',
        'customerPk' => 'CustomerPk',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->businessRelationType) {
            $res['BusinessRelationType'] = $this->businessRelationType;
        }

        if (null !== $this->customerPk) {
            $res['CustomerPk'] = $this->customerPk;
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
        if (isset($map['BusinessRelationType'])) {
            $model->businessRelationType = $map['BusinessRelationType'];
        }

        if (isset($map['CustomerPk'])) {
            $model->customerPk = $map['CustomerPk'];
        }

        return $model;
    }
}
