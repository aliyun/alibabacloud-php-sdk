<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\DataResultsValue\inventories\cancellationPolicy;

use AlibabaCloud\Dara\Model;

class providerCancellationPolicyInfoList extends Model
{
    /**
     * @var string
     */
    public $cancelDateTime;

    /**
     * @var float
     */
    public $cancellationFee;

    /**
     * @var int
     */
    public $nightCount;

    /**
     * @var string
     */
    public $currency;
    protected $_name = [
        'cancelDateTime' => 'cancelDateTime',
        'cancellationFee' => 'cancellationFee',
        'nightCount' => 'nightCount',
        'currency' => 'currency',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->cancelDateTime) {
            $res['cancelDateTime'] = $this->cancelDateTime;
        }

        if (null !== $this->cancellationFee) {
            $res['cancellationFee'] = $this->cancellationFee;
        }

        if (null !== $this->nightCount) {
            $res['nightCount'] = $this->nightCount;
        }

        if (null !== $this->currency) {
            $res['currency'] = $this->currency;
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
        if (isset($map['cancelDateTime'])) {
            $model->cancelDateTime = $map['cancelDateTime'];
        }

        if (isset($map['cancellationFee'])) {
            $model->cancellationFee = $map['cancellationFee'];
        }

        if (isset($map['nightCount'])) {
            $model->nightCount = $map['nightCount'];
        }

        if (isset($map['currency'])) {
            $model->currency = $map['currency'];
        }

        return $model;
    }
}
