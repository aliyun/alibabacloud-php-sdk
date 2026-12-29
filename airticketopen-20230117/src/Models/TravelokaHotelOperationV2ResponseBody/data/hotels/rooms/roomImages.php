<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\rooms;

use AlibabaCloud\Dara\Model;

class roomImages extends Model
{
    /**
     * @var string
     */
    public $caption;

    /**
     * @var bool
     */
    public $isActive;

    /**
     * @var bool
     */
    public $isMain;

    /**
     * @var int
     */
    public $sort;

    /**
     * @var string
     */
    public $url;
    protected $_name = [
        'caption' => 'caption',
        'isActive' => 'isActive',
        'isMain' => 'isMain',
        'sort' => 'sort',
        'url' => 'url',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->caption) {
            $res['caption'] = $this->caption;
        }

        if (null !== $this->isActive) {
            $res['isActive'] = $this->isActive;
        }

        if (null !== $this->isMain) {
            $res['isMain'] = $this->isMain;
        }

        if (null !== $this->sort) {
            $res['sort'] = $this->sort;
        }

        if (null !== $this->url) {
            $res['url'] = $this->url;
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
        if (isset($map['caption'])) {
            $model->caption = $map['caption'];
        }

        if (isset($map['isActive'])) {
            $model->isActive = $map['isActive'];
        }

        if (isset($map['isMain'])) {
            $model->isMain = $map['isMain'];
        }

        if (isset($map['sort'])) {
            $model->sort = $map['sort'];
        }

        if (isset($map['url'])) {
            $model->url = $map['url'];
        }

        return $model;
    }
}
