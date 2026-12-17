<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent\suggestions\action;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dysmsapi\V20180501\Models\SendRcsMessageRequest\content\richCard\standaloneCard\cardContent\suggestions\action\viewLocationAction\latLong;

class viewLocationAction extends Model
{
    /**
     * @var string
     */
    public $label;

    /**
     * @var latLong
     */
    public $latLong;

    /**
     * @var string
     */
    public $query;
    protected $_name = [
        'label' => 'Label',
        'latLong' => 'LatLong',
        'query' => 'Query',
    ];

    public function validate()
    {
        if (null !== $this->latLong) {
            $this->latLong->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->label) {
            $res['Label'] = $this->label;
        }

        if (null !== $this->latLong) {
            $res['LatLong'] = null !== $this->latLong ? $this->latLong->toArray($noStream) : $this->latLong;
        }

        if (null !== $this->query) {
            $res['Query'] = $this->query;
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
        if (isset($map['Label'])) {
            $model->label = $map['Label'];
        }

        if (isset($map['LatLong'])) {
            $model->latLong = latLong::fromMap($map['LatLong']);
        }

        if (isset($map['Query'])) {
            $model->query = $map['Query'];
        }

        return $model;
    }
}
