<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models\UpdateSatelliteResponseBody;

use AlibabaCloud\Dara\Model;

class satellite extends Model
{
    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $satelliteId;

    /**
     * @var string
     */
    public $satelliteName;

    /**
     * @var string
     */
    public $token;

    /**
     * @var string
     */
    public $updateTime;
    protected $_name = [
        'createTime' => 'createTime',
        'description' => 'description',
        'satelliteId' => 'satelliteId',
        'satelliteName' => 'satelliteName',
        'token' => 'token',
        'updateTime' => 'updateTime',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createTime) {
            $res['createTime'] = $this->createTime;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->satelliteId) {
            $res['satelliteId'] = $this->satelliteId;
        }

        if (null !== $this->satelliteName) {
            $res['satelliteName'] = $this->satelliteName;
        }

        if (null !== $this->token) {
            $res['token'] = $this->token;
        }

        if (null !== $this->updateTime) {
            $res['updateTime'] = $this->updateTime;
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
        if (isset($map['createTime'])) {
            $model->createTime = $map['createTime'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['satelliteId'])) {
            $model->satelliteId = $map['satelliteId'];
        }

        if (isset($map['satelliteName'])) {
            $model->satelliteName = $map['satelliteName'];
        }

        if (isset($map['token'])) {
            $model->token = $map['token'];
        }

        if (isset($map['updateTime'])) {
            $model->updateTime = $map['updateTime'];
        }

        return $model;
    }
}
