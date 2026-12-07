<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Wyota\V20210420\Models\ListIpGeolocationResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string[]
     */
    public $locationLists;
    protected $_name = [
        'locationLists' => 'LocationLists',
    ];

    public function validate()
    {
        if (\is_array($this->locationLists)) {
            Model::validateArray($this->locationLists);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->locationLists) {
            if (\is_array($this->locationLists)) {
                $res['LocationLists'] = [];
                $n1 = 0;
                foreach ($this->locationLists as $item1) {
                    $res['LocationLists'][$n1] = $item1;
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
        if (isset($map['LocationLists'])) {
            if (!empty($map['LocationLists'])) {
                $model->locationLists = [];
                $n1 = 0;
                foreach ($map['LocationLists'] as $item1) {
                    $model->locationLists[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
