<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\externalAccessDetail\sources;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AccessAnalyzer\V20240201\Models\GetFindingResponseBody\finding\findingDetail\externalAccessDetail\sources\detail\accessPointDetail;

class detail extends Model
{
    /**
     * @var accessPointDetail
     */
    public $accessPointDetail;

    /**
     * @var string
     */
    public $aclDetail;
    protected $_name = [
        'accessPointDetail' => 'AccessPointDetail',
        'aclDetail' => 'AclDetail',
    ];

    public function validate()
    {
        if (null !== $this->accessPointDetail) {
            $this->accessPointDetail->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessPointDetail) {
            $res['AccessPointDetail'] = null !== $this->accessPointDetail ? $this->accessPointDetail->toArray($noStream) : $this->accessPointDetail;
        }

        if (null !== $this->aclDetail) {
            $res['AclDetail'] = $this->aclDetail;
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
        if (isset($map['AccessPointDetail'])) {
            $model->accessPointDetail = accessPointDetail::fromMap($map['AccessPointDetail']);
        }

        if (isset($map['AclDetail'])) {
            $model->aclDetail = $map['AclDetail'];
        }

        return $model;
    }
}
