<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\externalAccessDetail\sources\detail;

use AlibabaCloud\Dara\Model;

class accessPointDetail extends Model
{
    /**
     * @var string
     */
    public $accessPointArn;
    protected $_name = [
        'accessPointArn' => 'AccessPointArn',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessPointArn) {
            $res['AccessPointArn'] = $this->accessPointArn;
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
        if (isset($map['AccessPointArn'])) {
            $model->accessPointArn = $map['AccessPointArn'];
        }

        return $model;
    }
}
