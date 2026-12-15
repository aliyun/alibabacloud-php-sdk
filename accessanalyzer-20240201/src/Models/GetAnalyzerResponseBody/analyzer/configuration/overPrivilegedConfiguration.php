<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetAnalyzerResponseBody\analyzer\configuration;

use AlibabaCloud\Dara\Model;

class overPrivilegedConfiguration extends Model
{
    /**
     * @var int
     */
    public $unusedAccessAge;
    protected $_name = [
        'unusedAccessAge' => 'UnusedAccessAge',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->unusedAccessAge) {
            $res['UnusedAccessAge'] = $this->unusedAccessAge;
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
        if (isset($map['UnusedAccessAge'])) {
            $model->unusedAccessAge = $map['UnusedAccessAge'];
        }

        return $model;
    }
}
