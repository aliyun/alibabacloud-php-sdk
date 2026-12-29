<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaIssueResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaIssueResponseBody\data\booking\rooms;

class booking extends Model
{
    /**
     * @var string
     */
    public $issuanceId;

    /**
     * @var string
     */
    public $providerHotelId;

    /**
     * @var rooms[]
     */
    public $rooms;

    /**
     * @var string
     */
    public $sourceProvider;

    /**
     * @var string
     */
    public $uniqueId;
    protected $_name = [
        'issuanceId' => 'issuanceId',
        'providerHotelId' => 'providerHotelId',
        'rooms' => 'rooms',
        'sourceProvider' => 'sourceProvider',
        'uniqueId' => 'uniqueId',
    ];

    public function validate()
    {
        if (\is_array($this->rooms)) {
            Model::validateArray($this->rooms);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->issuanceId) {
            $res['issuanceId'] = $this->issuanceId;
        }

        if (null !== $this->providerHotelId) {
            $res['providerHotelId'] = $this->providerHotelId;
        }

        if (null !== $this->rooms) {
            if (\is_array($this->rooms)) {
                $res['rooms'] = [];
                $n1 = 0;
                foreach ($this->rooms as $item1) {
                    $res['rooms'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->sourceProvider) {
            $res['sourceProvider'] = $this->sourceProvider;
        }

        if (null !== $this->uniqueId) {
            $res['uniqueId'] = $this->uniqueId;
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
        if (isset($map['issuanceId'])) {
            $model->issuanceId = $map['issuanceId'];
        }

        if (isset($map['providerHotelId'])) {
            $model->providerHotelId = $map['providerHotelId'];
        }

        if (isset($map['rooms'])) {
            if (!empty($map['rooms'])) {
                $model->rooms = [];
                $n1 = 0;
                foreach ($map['rooms'] as $item1) {
                    $model->rooms[$n1] = rooms::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['sourceProvider'])) {
            $model->sourceProvider = $map['sourceProvider'];
        }

        if (isset($map['uniqueId'])) {
            $model->uniqueId = $map['uniqueId'];
        }

        return $model;
    }
}
