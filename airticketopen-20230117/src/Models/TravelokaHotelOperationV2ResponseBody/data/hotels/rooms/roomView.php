<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\rooms;

use AlibabaCloud\Dara\Model;

class roomView extends Model
{
    /**
     * @var bool
     */
    public $hasWindow;

    /**
     * @var string[]
     */
    public $roomViews;
    protected $_name = [
        'hasWindow' => 'hasWindow',
        'roomViews' => 'roomViews',
    ];

    public function validate()
    {
        if (\is_array($this->roomViews)) {
            Model::validateArray($this->roomViews);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->hasWindow) {
            $res['hasWindow'] = $this->hasWindow;
        }

        if (null !== $this->roomViews) {
            if (\is_array($this->roomViews)) {
                $res['roomViews'] = [];
                $n1 = 0;
                foreach ($this->roomViews as $item1) {
                    $res['roomViews'][$n1] = $item1;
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
        if (isset($map['hasWindow'])) {
            $model->hasWindow = $map['hasWindow'];
        }

        if (isset($map['roomViews'])) {
            if (!empty($map['roomViews'])) {
                $model->roomViews = [];
                $n1 = 0;
                foreach ($map['roomViews'] as $item1) {
                    $model->roomViews[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
