<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBulkRoomListResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AirticketOpen\V20230117\Models\DataResultsValue;

class data extends Model
{
    /**
     * @var DataResultsValue[][]
     */
    public $results;
    protected $_name = [
        'results' => 'results',
    ];

    public function validate()
    {
        if (\is_array($this->results)) {
            Model::validateArray($this->results);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->results) {
            if (\is_array($this->results)) {
                $res['results'] = [];
                foreach ($this->results as $key1 => $value1) {
                    if (\is_array($value1)) {
                        $res['results'][$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $res['results'][$key1][$n2] = null !== $item2 ? $item2->toArray($noStream) : $item2;
                            ++$n2;
                        }
                    }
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
        if (isset($map['results'])) {
            if (!empty($map['results'])) {
                $model->results = [];
                foreach ($map['results'] as $key1 => $value1) {
                    if (!empty($value1)) {
                        $model->results[$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $model->results[$key1][$n2] = DataResultsValue::fromMap($item2);
                            ++$n2;
                        }
                    }
                }
            }
        }

        return $model;
    }
}
