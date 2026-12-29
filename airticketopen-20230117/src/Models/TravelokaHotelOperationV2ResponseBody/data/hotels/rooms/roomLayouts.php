<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\rooms;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\rooms\roomLayouts\arrangements;

class roomLayouts extends Model
{
    /**
     * @var arrangements[]
     */
    public $arrangements;
    protected $_name = [
        'arrangements' => 'arrangements',
    ];

    public function validate()
    {
        if (\is_array($this->arrangements)) {
            Model::validateArray($this->arrangements);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->arrangements) {
            if (\is_array($this->arrangements)) {
                $res['arrangements'] = [];
                $n1 = 0;
                foreach ($this->arrangements as $item1) {
                    $res['arrangements'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['arrangements'])) {
            if (!empty($map['arrangements'])) {
                $model->arrangements = [];
                $n1 = 0;
                foreach ($map['arrangements'] as $item1) {
                    $model->arrangements[$n1] = arrangements::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
