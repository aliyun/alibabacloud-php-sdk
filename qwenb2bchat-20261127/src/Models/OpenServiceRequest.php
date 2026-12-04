<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\QwenB2BChat\V20261127\Models;

use AlibabaCloud\Dara\Model;

class OpenServiceRequest extends Model
{
    /**
     * @var bool
     */
    public $openBenefits;

    /**
     * @var string
     */
    public $tenantName;
    protected $_name = [
        'openBenefits' => 'openBenefits',
        'tenantName' => 'tenantName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->openBenefits) {
            $res['openBenefits'] = $this->openBenefits;
        }

        if (null !== $this->tenantName) {
            $res['tenantName'] = $this->tenantName;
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
        if (isset($map['openBenefits'])) {
            $model->openBenefits = $map['openBenefits'];
        }

        if (isset($map['tenantName'])) {
            $model->tenantName = $map['tenantName'];
        }

        return $model;
    }
}
