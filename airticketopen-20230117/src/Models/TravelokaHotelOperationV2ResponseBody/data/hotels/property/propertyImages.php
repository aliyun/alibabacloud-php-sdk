<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaHotelOperationV2ResponseBody\data\hotels\property;

use AlibabaCloud\Dara\Model;

class propertyImages extends Model
{
    /**
     * @var string
     */
    public $caption;

    /**
     * @var int
     */
    public $height;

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

    /**
     * @var int
     */
    public $width;
    protected $_name = [
        'caption' => 'caption',
        'height' => 'height',
        'isActive' => 'isActive',
        'isMain' => 'isMain',
        'sort' => 'sort',
        'url' => 'url',
        'width' => 'width',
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

        if (null !== $this->height) {
            $res['height'] = $this->height;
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

        if (null !== $this->width) {
            $res['width'] = $this->width;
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

        if (isset($map['height'])) {
            $model->height = $map['height'];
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

        if (isset($map['width'])) {
            $model->width = $map['width'];
        }

        return $model;
    }
}
