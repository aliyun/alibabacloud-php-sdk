<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookingSummaryResponseBody\data\providerRoomBookingSummaryList\cancellationPolicy;

use AlibabaCloud\Dara\Model;

class providerCancellationPolicyInfoList extends Model
{
    /**
     * @var string
     */
    public $tracerId;

    /**
     * @var string
     */
    public $cancelDateTime;

    /**
     * @var float
     */
    public $cancellationFee;

    /**
     * @var string
     */
    public $currency;

    /**
     * @var int
     */
    public $nightCount;
    protected $_name = [
        'tracerId' => 'TracerId',
        'cancelDateTime' => 'cancelDateTime',
        'cancellationFee' => 'cancellationFee',
        'currency' => 'currency',
        'nightCount' => 'nightCount',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->tracerId) {
            $res['TracerId'] = $this->tracerId;
        }

        if (null !== $this->cancelDateTime) {
            $res['cancelDateTime'] = $this->cancelDateTime;
        }

        if (null !== $this->cancellationFee) {
            $res['cancellationFee'] = $this->cancellationFee;
        }

        if (null !== $this->currency) {
            $res['currency'] = $this->currency;
        }

        if (null !== $this->nightCount) {
            $res['nightCount'] = $this->nightCount;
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

        if (isset($map['cancelDateTime'])) {
            $model->cancelDateTime = $map['cancelDateTime'];
        }

        if (isset($map['cancellationFee'])) {
            $model->cancellationFee = $map['cancellationFee'];
        }

        if (isset($map['currency'])) {
            $model->currency = $map['currency'];
        }

        if (isset($map['nightCount'])) {
            $model->nightCount = $map['nightCount'];
        }

        return $model;
    }
}
