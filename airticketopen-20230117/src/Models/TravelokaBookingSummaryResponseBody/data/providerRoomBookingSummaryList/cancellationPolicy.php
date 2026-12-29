<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookingSummaryResponseBody\data\providerRoomBookingSummaryList;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookingSummaryResponseBody\data\providerRoomBookingSummaryList\cancellationPolicy\providerCancellationPolicyInfoList;

class cancellationPolicy extends Model
{
    /**
     * @var string
     */
    public $tracerId;

    /**
     * @var providerCancellationPolicyInfoList[]
     */
    public $providerCancellationPolicyInfoList;
    protected $_name = [
        'tracerId' => 'TracerId',
        'providerCancellationPolicyInfoList' => 'providerCancellationPolicyInfoList',
    ];

    public function validate()
    {
        if (\is_array($this->providerCancellationPolicyInfoList)) {
            Model::validateArray($this->providerCancellationPolicyInfoList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->tracerId) {
            $res['TracerId'] = $this->tracerId;
        }

        if (null !== $this->providerCancellationPolicyInfoList) {
            if (\is_array($this->providerCancellationPolicyInfoList)) {
                $res['providerCancellationPolicyInfoList'] = [];
                $n1 = 0;
                foreach ($this->providerCancellationPolicyInfoList as $item1) {
                    $res['providerCancellationPolicyInfoList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['TracerId'])) {
            $model->tracerId = $map['TracerId'];
        }

        if (isset($map['providerCancellationPolicyInfoList'])) {
            if (!empty($map['providerCancellationPolicyInfoList'])) {
                $model->providerCancellationPolicyInfoList = [];
                $n1 = 0;
                foreach ($map['providerCancellationPolicyInfoList'] as $item1) {
                    $model->providerCancellationPolicyInfoList[$n1] = providerCancellationPolicyInfoList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
