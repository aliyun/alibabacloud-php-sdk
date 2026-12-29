<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaIssueResponseBody\data\booking\rooms;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaIssueResponseBody\data\booking\rooms\guestInfo\guests;

class guestInfo extends Model
{
    /**
     * @var guests[]
     */
    public $guests;

    /**
     * @var int
     */
    public $numAdults;

    /**
     * @var int
     */
    public $numChildren;
    protected $_name = [
        'guests' => 'guests',
        'numAdults' => 'numAdults',
        'numChildren' => 'numChildren',
    ];

    public function validate()
    {
        if (\is_array($this->guests)) {
            Model::validateArray($this->guests);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->guests) {
            if (\is_array($this->guests)) {
                $res['guests'] = [];
                $n1 = 0;
                foreach ($this->guests as $item1) {
                    $res['guests'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->numAdults) {
            $res['numAdults'] = $this->numAdults;
        }

        if (null !== $this->numChildren) {
            $res['numChildren'] = $this->numChildren;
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
        if (isset($map['guests'])) {
            if (!empty($map['guests'])) {
                $model->guests = [];
                $n1 = 0;
                foreach ($map['guests'] as $item1) {
                    $model->guests[$n1] = guests::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['numAdults'])) {
            $model->numAdults = $map['numAdults'];
        }

        if (isset($map['numChildren'])) {
            $model->numChildren = $map['numChildren'];
        }

        return $model;
    }
}
