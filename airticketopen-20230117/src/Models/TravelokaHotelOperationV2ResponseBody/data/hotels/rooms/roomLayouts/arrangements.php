<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\rooms\roomLayouts;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\rooms\roomLayouts\arrangements\beds;

class arrangements extends Model
{
    /**
     * @var beds[]
     */
    public $beds;
    protected $_name = [
        'beds' => 'beds',
    ];

    public function validate()
    {
        if (\is_array($this->beds)) {
            Model::validateArray($this->beds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->beds) {
            if (\is_array($this->beds)) {
                $res['beds'] = [];
                $n1 = 0;
                foreach ($this->beds as $item1) {
                    $res['beds'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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
        if (isset($map['beds'])) {
            if (!empty($map['beds'])) {
                $model->beds = [];
                $n1 = 0;
                foreach ($map['beds'] as $item1) {
                    $model->beds[$n1] = beds::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
