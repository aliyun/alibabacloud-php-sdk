<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaRoomListResponseBody\data\results\room;

use AlibabaCloud\Dara\Model;

class embeddedAssets extends Model
{
    /**
     * @var int
     */
    public $height;

    /**
     * @var string
     */
    public $url;

    /**
     * @var int
     */
    public $width;
    protected $_name = [
        'height' => 'height',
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
        if (null !== $this->height) {
            $res['height'] = $this->height;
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
        if (isset($map['height'])) {
            $model->height = $map['height'];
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
