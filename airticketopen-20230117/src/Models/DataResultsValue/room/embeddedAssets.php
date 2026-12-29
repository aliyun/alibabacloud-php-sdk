<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\DataResultsValue\room;

use AlibabaCloud\Dara\Model;

class embeddedAssets extends Model
{
    /**
     * @var string
     */
    public $url;

    /**
     * @var int
     */
    public $width;

    /**
     * @var int
     */
    public $height;
    protected $_name = [
        'url' => 'url',
        'width' => 'width',
        'height' => 'height',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->url) {
            $res['url'] = $this->url;
        }

        if (null !== $this->width) {
            $res['width'] = $this->width;
        }

        if (null !== $this->height) {
            $res['height'] = $this->height;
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
        if (isset($map['url'])) {
            $model->url = $map['url'];
        }

        if (isset($map['width'])) {
            $model->width = $map['width'];
        }

        if (isset($map['height'])) {
            $model->height = $map['height'];
        }

        return $model;
    }
}
