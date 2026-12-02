<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SasRasp\V20240727\Models\DescribeSaeMsgByPodListResponseBody;

use AlibabaCloud\Dara\Model;

class podAccessRaspList extends Model
{
    /**
     * @var bool
     */
    public $accessRaspState;

    /**
     * @var string
     */
    public $podId;
    protected $_name = [
        'accessRaspState' => 'AccessRaspState',
        'podId' => 'PodId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessRaspState) {
            $res['AccessRaspState'] = $this->accessRaspState;
        }

        if (null !== $this->podId) {
            $res['PodId'] = $this->podId;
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
        if (isset($map['AccessRaspState'])) {
            $model->accessRaspState = $map['AccessRaspState'];
        }

        if (isset($map['PodId'])) {
            $model->podId = $map['PodId'];
        }

        return $model;
    }
}
