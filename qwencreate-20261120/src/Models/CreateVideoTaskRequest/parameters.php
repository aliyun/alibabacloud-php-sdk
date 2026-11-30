<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\QwenCreate\V20261120\Models\CreateVideoTaskRequest;

use AlibabaCloud\Dara\Model;

class parameters extends Model
{
    /**
     * @var bool
     */
    public $aiWatermark;

    /**
     * @var bool
     */
    public $brandWatermark;

    /**
     * @var int
     */
    public $duration;

    /**
     * @var string
     */
    public $resolution;
    protected $_name = [
        'aiWatermark' => 'aiWatermark',
        'brandWatermark' => 'brandWatermark',
        'duration' => 'duration',
        'resolution' => 'resolution',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aiWatermark) {
            $res['aiWatermark'] = $this->aiWatermark;
        }

        if (null !== $this->brandWatermark) {
            $res['brandWatermark'] = $this->brandWatermark;
        }

        if (null !== $this->duration) {
            $res['duration'] = $this->duration;
        }

        if (null !== $this->resolution) {
            $res['resolution'] = $this->resolution;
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
        if (isset($map['aiWatermark'])) {
            $model->aiWatermark = $map['aiWatermark'];
        }

        if (isset($map['brandWatermark'])) {
            $model->brandWatermark = $map['brandWatermark'];
        }

        if (isset($map['duration'])) {
            $model->duration = $map['duration'];
        }

        if (isset($map['resolution'])) {
            $model->resolution = $map['resolution'];
        }

        return $model;
    }
}
